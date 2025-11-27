<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DangKyKhoaHoc;
use App\Models\KhachHang;
use App\Http\Requests\DangKyKhoaHocRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DangKyKhoaHocController extends Controller
{
    // HÀM 1: TẠO ĐƠN HÀNG (API: hoc-vien/dang-ky-khoa-hoc)
   public function dangKy(DangKyKhoaHocRequest $request)
    {
        /** @var KhachHang $user */
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Lỗi xác thực.'], 401);
        }

        try {
            // TÌM BẢN GHI ĐÃ TỒN TẠI (Đã thanh toán hoặc đang chờ)
            $existingRegistration = DangKyKhoaHoc::where('id_khach_hang', $user->id)
                ->where('id_khoa_hoc', $request->id_khoa_hoc)
                ->whereIn('trang_thai_thanh_toan', [0, 1])
                ->first();

            if ($existingRegistration) {
                $msg = $existingRegistration->trang_thai_thanh_toan == 1
                    ? 'Bạn đã thanh toán khóa học này rồi.'
                    : 'Bạn đã có đơn hàng đang chờ thanh toán. Vui lòng hoàn tất giao dịch.';
                 return response()->json(['status' => 0, 'message' => $msg], 409);
            }

            // 1. Tạo Mã giao dịch duy nhất
            do {
                $maGiaoDich = 'DTK-' . Str::upper(Str::random(10));
            } while (DangKyKhoaHoc::where('ma_giao_dich', $maGiaoDich)->exists());

            // 2. Lưu đơn hàng vào Database (Trạng thái: 0 - Chờ thanh toán)
            $registration = DangKyKhoaHoc::create([
                'id_khach_hang' => $user->id,
                'id_khoa_hoc' => $request->id_khoa_hoc,
                'ma_giao_dich' => $maGiaoDich,
                'gia_thanh_toan' => $request->gia_khoa_hoc,
                'trang_thai_thanh_toan' => 0, // Chờ thanh toán
            ]);

            // 3. Trả về thông tin cần thiết cho Frontend
            return response()->json([
                'status' => 1,
                'message' => 'Tạo đơn hàng thành công, chuyển sang xác nhận.',
                'ma_giao_dich' => $maGiaoDich,
                'tong_tien' => number_format($request->gia_khoa_hoc, 0, '.', ''),
                'id_dang_ky' => $registration->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Lỗi đăng ký khóa học: ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => 'Lỗi server khi tạo đơn hàng.'], 500);
        }
    }
    public function thanhToanBangVi(Request $request)
    {
        $request->validate([
            'id_dang_ky' => 'required|integer|exists:dang_ky_khoa_hocs,id',
        ]);

        /** @var KhachHang $user */
        $user = Auth::guard('sanctum')->user();
        $registrationId = $request->id_dang_ky;

        // 1. Lấy đơn hàng chờ thanh toán
        $registration = DangKyKhoaHoc::where('id', $registrationId)
            ->where('id_khach_hang', $user->id)
            ->where('trang_thai_thanh_toan', 0) // Phải là đơn chờ thanh toán
            ->first();

        if (!$registration) {
            return response()->json(['status' => 0, 'message' => 'Đơn hàng không tồn tại hoặc đã được thanh toán.'], 404);
        }

        $coursePrice = $registration->gia_thanh_toan;

        // 2. Kiểm tra số dư
        if ($user->balance < $coursePrice) {
            return response()->json([
                'status' => 0,
                'message' => 'Số dư ví không đủ (' . number_format($user->balance) . ' VNĐ). Vui lòng nạp thêm tiền.'
            ], 402);
        }

        DB::beginTransaction();
        try {
            // 3. Trừ tiền khỏi ví
            $user->balance -= $coursePrice;
            $user->save();

            // 4. Cập nhật trạng thái đăng ký
            $registration->trang_thai_thanh_toan = 1; // Đã thanh toán qua ví
            $registration->save();

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Thanh toán thành công! Khóa học đã được mở khóa.',
                'new_balance' => $user->balance,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi thanh toán bằng ví (đơn hàng ID ' . $registrationId . '): ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => 'Lỗi hệ thống khi thực hiện giao dịch.'], 500);
        }
    }

    // HÀM 2: XÁC NHẬN THANH TOÁN (API: hoc-vien/xac-nhan-thanh-toan)
    public function xacNhanThanhToan(Request $request)
    {
        $request->validate([
            'ma_giao_dich' => 'required|string|max:255',
        ]);

        try {
            $registration = DangKyKhoaHoc::where('ma_giao_dich', $request->ma_giao_dich)
                ->where('trang_thai_thanh_toan', 0) // Chỉ xác nhận đơn hàng đang chờ
                ->first();

            if (!$registration) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Mã giao dịch không hợp lệ hoặc đã được xác nhận.'
                ]);
            }

            // Cập nhật trạng thái thanh toán
            $registration->trang_thai_thanh_toan = 1; // Đã thanh toán
            $registration->save();

            return response()->json([
                'status' => 1,
                'message' => 'Xác nhận thanh toán thành công. Khóa học đã được mở khóa.'
            ]);

        } catch (\Exception $e) {
            Log::error('Lỗi xác nhận thanh toán: ' . $e->getMessage());
            return response()->json([
                'status' => 0,
                'message' => 'Lỗi server khi xác nhận thanh toán.'
            ], 500);
        }
    }

    public function muaKhoaHoc(DangKyKhoaHocRequest $request)
    {
        /** @var KhachHang $user */
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Lỗi xác thực.'], 401);
        }

        $coursePrice = (float)$request->gia_khoa_hoc;

        // 1. Kiểm tra số dư và đăng ký trùng lặp (giữ nguyên logic)
        if ($user->balance < $coursePrice) {
            return response()->json([
                'status' => 0,
                'message' => 'Số dư ví không đủ để mua khóa học này. Vui lòng nạp thêm tiền.'
            ], 402);
        }

        $existingRegistration = DangKyKhoaHoc::where('id_khach_hang', $user->id)
            ->where('id_khoa_hoc', $request->id_khoa_hoc)
            ->where('trang_thai_thanh_toan', 1)
            ->exists();

        if ($existingRegistration) {
            return response()->json(['status' => 0, 'message' => 'Bạn đã sở hữu khóa học này rồi.'], 409);
        }

        DB::beginTransaction();
        try {
            // 3. Trừ tiền khỏi ví
            $user->balance -= $coursePrice;
            $user->save();

            // 4. Tạo mã giao dịch và đăng ký khóa học
            $registration = DangKyKhoaHoc::create([
                'id_khach_hang' => $user->id,
                'id_khoa_hoc' => $request->id_khoa_hoc,
                'ma_giao_dich' => 'MUA-' . Str::upper(Str::random(8)),
                'gia_thanh_toan' => $coursePrice,
                'trang_thai_thanh_toan' => 1,
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Mua khóa học thành công! Khóa học đã được thêm vào danh sách của bạn.',
                'new_balance' => $user->balance,
                'id_dang_ky' => $registration->id,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            // FIX CÚ PHÁP LOG VÀ RETURN JSON: Bỏ Named Arguments và \
            Log::error('Lỗi mua khóa học bằng ví: ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => 'Lỗi hệ thống khi thực hiện giao dịch.'], 500);
        }
    }

  public function getRegisteredCourses()
{
    $user = Auth::guard('sanctum')->user();
    if (!$user) {
        return response()->json(['status' => 0, 'message' => 'Lỗi xác thực.'], 401);
    }

    try {
        // Nếu sau này có quan hệ giảng viên thì sửa thành: with(['khoaHoc.giangVien'])
        $registeredCourses = DangKyKhoaHoc::with('khoaHoc.giangVien')
            ->where('id_khach_hang', $user->id)
            ->where('trang_thai_thanh_toan', 1)
            ->orderByDesc('ngay_dang_ky')
            ->get();

        $data = $registeredCourses->map(function ($reg) {
            $khoaHoc = $reg->khoaHoc;

            if (!$khoaHoc) {
                return null;
            }

            $trinhDo = $khoaHoc->trinh_do ?? 'N/A';
            $hinhAnh = $khoaHoc->hinh_anh;

            // --- FIX URL ẢNH AN TOÀN ---
            if ($hinhAnh && (Str::startsWith($hinhAnh, 'http://') || Str::startsWith($hinhAnh, 'https://'))) {
                $imageUrl = $hinhAnh;
            } else if ($hinhAnh) {
                $imageUrl = url('storage/' . $hinhAnh);
            } else {
                $imageUrl = null;
            }
            if ($khoaHoc->giangVien) {
                $tenGiangVien = $khoaHoc->giangVien->ten_giang_vien;
                // Bạn có thể lấy thêm avatar giảng viên nếu muốn: $khoaHoc->giangVien->avatar
            } else {
                $tenGiangVien = 'Đội ngũ F3-DevTalk'; // Tên hiển thị mặc định nếu chưa gán giảng viên
            }

            return [
                'id_dang_ky' => $reg->id,
                'id_khoa_hoc' => $reg->id_khoa_hoc,
                'ten_khoa_hoc' => $khoaHoc->ten_khoa_hoc ?? 'N/A',
                'trinh_do' => $trinhDo,
                'gia' => $reg->gia_thanh_toan,
                'hinh_anh' => $imageUrl,
                'mo_ta_ngan' => $khoaHoc->mo_ta_ngan ?? 'N/A',
                'ngay_dang_ky' => $reg->ngay_dang_ky ? $reg->ngay_dang_ky->format('d/m/Y H:i') : null,

                // THÊM DÒNG NÀY ĐỂ GỬI VỀ FRONTEND
                'ten_giang_vien' => $tenGiangVien,
            ];
        })->filter()->values();

        return response()->json([
            'status' => 1,
            'message' => 'Lấy danh sách khóa học đã đăng ký thành công.',
            'data' => $data,
        ]);

    } catch (\Exception $e) {
    // Tạm thời return lỗi chi tiết ra màn hình để xem
    return response()->json([
        'status' => 0,
        'message' => 'Lỗi chi tiết: ' . $e->getMessage() . ' tại dòng ' . $e->getLine()
    ], 500);
}
}
    public function danhSachGiaoDich()
    {
        // Lấy dữ liệu kèm thông tin Khách hàng và Khóa học
        // Lưu ý: Model DangKyKhoaHoc phải có function khachHang() và khoaHoc()
        $giaoDichs = DangKyKhoaHoc::with(['khachHang', 'khoaHoc'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        $data = $giaoDichs->map(function($item) {
            return [
                'id'              => $item->id,
                'date'            => $item->created_at ? $item->created_at->format('d/m/Y H:i') : '',
                'courseCode'      => $item->khoaHoc->ma_khoa_hoc ?? 'N/A',
                'courseName'      => $item->khoaHoc->ten_khoa_hoc ?? 'Không xác định',
                // Kiểm tra xem quan hệ khachHang có tồn tại không
                'account'         => $item->khachHang ? ($item->khachHang->ho_ten ?? $item->khachHang->ten_tai_khoan) : 'Khách vãng lai',
                'email'           => $item->khachHang->email ?? '',
                'amount'          => $item->gia_thanh_toan,
                'transactionCode' => $item->ma_giao_dich,
                'status'          => $item->trang_thai_thanh_toan // 1: Đã thanh toán, 0: Chờ
            ];
        });

        return response()->json([
            'status' => 1,
            'data'   => $data
        ]);
    }

}
