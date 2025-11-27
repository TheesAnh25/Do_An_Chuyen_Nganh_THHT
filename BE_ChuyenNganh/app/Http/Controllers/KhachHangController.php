<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Http\Requests\KhachHangDangKyRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class KhachHangController extends Controller
{
    public function store(KhachHangDangKyRequest $request)
    {
        KhachHang::create([
            'ten_tai_khoan' => $request->ten_tai_khoan,
            'password'      => Hash::make($request->password),
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Bạn Đăng Ký Tài Khoản  ' . $request->email . '  Thành Công'
        ]);
    }
public function login(Request $request)
{
    // 1. KHỞI TẠO VÀ CHẠY VALIDATION
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Email không được để trống.',
        'email.email'    => 'Email không đúng định dạng.',
        'password.required' => 'Mật khẩu không được để trống.',
    ]);

    // 2. KIỂM TRA LỖI VALIDATION
    if ($validator->fails()) {
        return response()->json([
            'status' => 0,
            'message' => 'Lỗi xác thực dữ liệu.',
            'errors' => $validator->errors() // Trả về chi tiết các lỗi
        ], 422); // Mã lỗi 422 Unprocessable Entity
    }

    // Logic Đăng nhập giữ nguyên

    $email = $request->email;
    $password = $request->password;

    $user = KhachHang::where('email', $email)->first();

    if (!$user || !Hash::check($password, $user->password)) {
        return response()->json([
            'status'  => 0,
            'message' => 'Tài khoản hoặc mật khẩu không đúng'
        ]);
    }

    // Trả về thêm thông tin ROLE
    return response()->json([
        'status'  => 1,
        'message' => 'Đăng nhập thành công',
        'key'     => $user->createToken('key_khach_hang')->plainTextToken,
        'role'    => $user->role,
        'user_id' => $user->id,
    ]);
}

    public function checkLogin(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if ($user && $user instanceof \App\Models\KhachHang) {
            return response()->json([
                'status' => 1,
            ]);
        }
    }



    public function thongTinTaiKhoan(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof \App\Models\KhachHang) {

            // TẠO URL TUYỆT ĐỐI NẾU CÓ DỮ LIỆU
            // LƯU Ý: Nếu ảnh của bạn không nằm trong thư mục 'storage', bạn cần thay đổi hàm asset()
            $avatarUrl = $user->anh_dai_dien ? asset('storage/' . $user->anh_dai_dien) : null;

            return response()->json([
                'status' => 1,
                'message' => 'Lấy thông tin người dùng thành công.',
                'data' => [
                    'id'                => $user->id,
                    'email'             => $user->email,
                    'ho_ten'            => $user->ho_ten ?? $user->ten_tai_khoan,
                    'so_dien_thoai'     => $user->so_dien_thoai,
                    'gioi_thieu_ngan'   => $user->gioi_thieu_ngan,
                    // TRẢ VỀ URL TUYỆT ĐỐI HOẶC NULL
                    'anh_dai_dien'      => $avatarUrl,
                ]
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Bạn chưa đăng nhập hoặc phiên đã hết hạn.',
        ], 401);
    }

    // ... (các hàm khác)

    public function capNhatThongTin(Request $request)
    {
        /** @var \App\Models\KhachHang $user */
        // 1. Lấy user hiện tại đang đăng nhập
        $user = Auth::guard('sanctum')->user(); // Hoặc guard bạn đang dùng

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy thông tin người dùng.'
            ], 401);
        }

        // 2. Validate dữ liệu cơ bản
        $rules = [
            'ho_ten'          => 'required|min:4',
            'so_dien_thoai'   => 'required|digits:10',
            'gioi_thieu_ngan' => 'nullable|string',
        ];

        // Nếu người dùng gửi lên password mới, cần validate thêm
        if ($request->filled('password')) {
            $rules['old_password'] = 'required'; // Bắt buộc phải có pass cũ
            $rules['password']     = 'min:6';    // Pass mới tối thiểu 6 ký tự
        }

        $validator = Validator::make($request->all(), $rules, [
            'required' => ':attribute không được để trống',
            'min'      => ':attribute quá ngắn',
            'digits'   => ':attribute phải là 10 số',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Xử lý logic đổi mật khẩu
        if ($request->filled('password')) {
            // Kiểm tra mật khẩu cũ có đúng không
            if (!Hash::check($request->old_password, $user->password)) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Mật khẩu cũ không chính xác!'
                ], 400); // 400 Bad Request
            }

            // Nếu đúng thì gán mật khẩu mới (đã mã hóa)
            $user->password = Hash::make($request->password);
        }

        // 4. Cập nhật các thông tin khác


        $user->ho_ten          = $request->ho_ten;
        $user->so_dien_thoai   = $request->so_dien_thoai;
        $user->gioi_thieu_ngan = $request->gioi_thieu_ngan;

        $user->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin thành công!',
            'data'    => $user
        ]);
    }
    public function index()
{
    // Lấy tất cả khách hàng, sắp xếp mới nhất lên đầu
    $khachHangs = KhachHang::orderBy('created_at', 'desc')->get();

    return response()->json([
        'status' => 1,
        'data' => $khachHangs
    ]);
}

public function destroy($id)
{
    $khachHang = KhachHang::find($id);

    if ($khachHang) {
        $khachHang->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa tài khoản thành công'
        ]);
    } else {
        return response()->json([
            'status' => 0,
            'message' => 'Tài khoản không tồn tại'
        ], 404);
    }
}
}
