<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteLoaiKhoaHocRequest;
use App\Http\Requests\LoaiKhoaHocRequest;
use App\Http\Requests\UpdateLoaiKhoaHocRequest;
use App\Models\LoaiKhoaHoc;
use Illuminate\Http\Request;
use App\Models\DanhGia;
use Illuminate\Support\Facades\Auth;
use App\Models\DangKyKhoaHoc;


class LoaiKhoaHocController extends Controller
{
    // Thêm hàm này vào LoaiKhoaHocController.php

    public function edit($id)
    {
        $khoaHoc = LoaiKhoaHoc::find($id);

        if ($khoaHoc) {
            return response()->json([
                'status' => 1,
                'data'   => $khoaHoc
            ]);
        } else {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy khóa học!'
            ], 404);
        }
    }
    public function store(LoaiKhoaHocRequest $request)
    {
        LoaiKhoaHoc::create([
            'ten_khoa_hoc'   => $request->ten_khoa_hoc,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta_ngan'     => $request->mo_ta_ngan,
            'gia'            => $request->gia,
            'trinh_do'       => $request->trinh_do,
            'thoi_gian'      => $request->thoi_gian,
            'hoc_duoc_gi'    => $request->hoc_duoc_gi,
            'noi_dung'       => $request->noi_dung,
            'mo_ta'          => $request->mo_ta,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới khóa học ' . $request->ten_khoa_hoc . ' thành công.'
        ]);
    }

    public function getData()
    {
        $data = LoaiKhoaHoc::get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function destroy(DeleteLoaiKhoaHocRequest $request)
    {
        LoaiKhoaHoc::where('id', $request->id)->delete();
        return response()->json([
            'status'    => 1,
            'message'   => 'Bạn đã xóa khóa học ' . $request->ten_khoa_hoc . ' thành công!'
        ]);
    }

    public function update(UpdateLoaiKhoaHocRequest $request)
    {
        LoaiKhoaHoc::where('id', $request->id)->update([
            'ten_khoa_hoc'   => $request->ten_khoa_hoc,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta_ngan'     => $request->mo_ta_ngan,
            'gia'            => $request->gia,
            'trinh_do'       => $request->trinh_do,
            'thoi_gian'      => $request->thoi_gian,
            'hoc_duoc_gi'    => $request->hoc_duoc_gi,
            'noi_dung'       => $request->noi_dung,
            'mo_ta'          => $request->mo_ta,
        ]);

        return response()->json([
            'status'    => 1,
            'message'   => 'Bạn đã cập nhật khóa học ' . $request->ten_khoa_hoc . ' thành công'
        ]);
    }

    public function changeStatus(Request $request)
    {
        $LoaiKhoaHoc = LoaiKhoaHoc::where('id', $request->id)->first();

        $LoaiKhoaHoc->tinh_trang = $LoaiKhoaHoc->tinh_trang == 1 ? 0 : 1;
        $LoaiKhoaHoc->save();

        return response()->json([
            'status'    => true,
            'message'   => 'Bạn đã cập nhật trạng thái khóa học ' . $request->ten_khoa_hoc . ' thành công'
        ]);
    }

    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = LoaiKhoaHoc::where('ten_khoa_hoc', 'like', $noi_dung)
            ->orWhere('mo_ta_ngan', 'like', $noi_dung)
            ->get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function chiTietKhoaHoc($id) {
    // Lấy khóa học
    $khoaHoc = LoaiKhoaHoc::find($id);

    if(!$khoaHoc) {
        return response()->json(['status' => 0, 'message' => 'Không tìm thấy']);
    }

    // Lấy danh sách đánh giá của khóa học này (kèm thông tin người đánh giá)
    $danhGia = DanhGia::where('id_khoa_hoc', $id)
                      ->with('khach_hang:id,ho_ten,anh_dai_dien') // Chỉ lấy tên và ảnh
                      ->orderBy('created_at', 'desc')
                      ->get();

    // Tính điểm trung bình
    $avgRating = $danhGia->avg('so_sao') ?? 0;

    return response()->json([
        'status' => 1,
        'data' => $khoaHoc,
        'reviews' => $danhGia,   // Trả về list đánh giá
        'rating_avg' => round($avgRating, 1), // Trả về điểm TB
        'review_count' => $danhGia->count()
    ]);
}

// Hàm gửi đánh giá
public function guiDanhGia(Request $request) {
    $user = Auth::guard('sanctum')->user();

    // 1. Validate dữ liệu đầu vào
    $request->validate([
        'id_khoa_hoc' => 'required|exists:loai_khoa_hocs,id', // Đảm bảo bảng tên là khoa_hoc
        'so_sao'      => 'required|integer|min:1|max:5',
        'noi_dung'    => 'required|string'
    ]);

    // 2. [QUAN TRỌNG] Kiểm tra xem user đã mua khóa học chưa
    // Giả sử bảng đăng ký tên là 'dang_ky_khoa_hocs' hoặc Model là DangKyKhoaHoc
    $daMua = DangKyKhoaHoc::where('id_khach_hang', $user->id)
                          ->where('id_khoa_hoc', $request->id_khoa_hoc)
                          // Nếu bạn có cột trạng thái thanh toán (ví dụ: 1 là đã thanh toán) thì thêm dòng dưới:
                          // ->where('trang_thai', 1)
                          ->exists();

    if (!$daMua) {
        return response()->json([
            'status' => 0,
            'message' => 'Bạn phải mua khóa học này mới có thể viết đánh giá!'
        ]);
    }

    // 3. Kiểm tra xem user đã đánh giá trước đó chưa (Tránh spam 1 người đánh giá nhiều lần)
    $daDanhGia = DanhGia::where('id_khach_hang', $user->id)
                        ->where('id_khoa_hoc', $request->id_khoa_hoc)
                        ->exists();

    if ($daDanhGia) {
        return response()->json([
            'status' => 0,
            'message' => 'Bạn đã đánh giá khóa học này rồi.'
        ]);
    }

    // 4. Nếu đã mua và chưa đánh giá -> Tạo đánh giá
    DanhGia::create([
        'id_khach_hang' => $user->id,
        'id_khoa_hoc'   => $request->id_khoa_hoc,
        'so_sao'        => $request->so_sao,
        'noi_dung'      => $request->noi_dung
    ]);

    return response()->json(['status' => 1, 'message' => 'Cảm ơn bạn đã đánh giá!']);
}
}
