<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\LoaiKhoaHocController;
use App\Http\Controllers\DangKyKhoaHocController;
use App\Http\Controllers\BaiHocController;
use App\Http\Controllers\ViienController;
use App\Http\Controllers\GiaoDichController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\CauHoiController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\ChatBotController;


Route::post('/khach-hang/dang-ky', [KhachHangController::class, 'store']);
Route::post('/khach-hang/dang-nhap', [KhachHangController::class, 'login']);
Route::get('/khach-hang/check-login', [KhachHangController::class, 'checkLogin']);
Route::get('/khach-hang/thong-tin-tai-khoan', [KhachHangController::class, 'thongTinTaiKhoan'])->middleware('auth:sanctum');
Route::post('khach-hang/cap-nhat-thong-tin', [KhachHangController::class, 'capNhatThongTin'])->middleware('auth:sanctum');


Route::post('hoc-vien/dang-ky-khoa-hoc', [DangKyKhoaHocController::class, 'dangKy']);

Route::post('hoc-vien/xac-nhan-thanh-toan', [DangKyKhoaHocController::class, 'xacNhanThanhToan']);
Route::post('hoc-vien/thanh-toan-bang-vi', [DangKyKhoaHocController::class, 'thanhToanBangVi']);

// --- KHÓA HỌC ĐÃ ĐĂNG KÝ (NEWLY ADDED) ---
Route::get('hoc-vien/khoa-hoc-dang-ki', [DangKyKhoaHocController::class, 'getRegisteredCourses']);

// --- Bài Học & Tiến Trình ---
Route::get('hoc-vien/bai-hoc/{id}', [BaiHocController::class, 'getLessonDetails']);
Route::post('hoc-vien/nop-bai-kiem-tra', [BaiHocController::class, 'submitQuiz']);
Route::post('hoc-vien/hoan-thanh-bai-hoc', [BaiHocController::class, 'markCompleted']);

Route::post('/hoc-vien/gui-danh-gia', [LoaiKhoaHocController::class, 'guiDanhGia']);


Route::get('/admin/danh-gia', [DanhGiaController::class, 'index']);
Route::delete('/admin/danh-gia/{id}', [DanhGiaController::class, 'destroy']);

Route::post('/admin/loai-khoa-hoc/create', [LoaiKhoaHocController::class, 'store']);
Route::post('/admin/loai-khoa-hoc/delete', [LoaiKhoaHocController::class, 'destroy']);
Route::post('/admin/loai-khoa-hoc/update', [LoaiKhoaHocController::class, 'update']);
Route::get('/admin/loai-khoa-hoc/data', [LoaiKhoaHocController::class, 'getData']);
Route::post('/admin/loai-khoa-hoc/change-status', [LoaiKhoaHocController::class, 'changeStatus']);
Route::post('/admin/loai-khoa-hoc/tim-kiem', [LoaiKhoaHocController::class, 'search']);
// Route này để lấy thông tin của 1 khóa học theo ID
Route::get('/admin/loai-khoa-hoc/edit/{id}', [LoaiKhoaHocController::class, 'edit']);

Route::get('/admin/khach-hang', [KhachHangController::class, 'index']);
Route::delete('/admin/khach-hang/{id}', [KhachHangController::class, 'destroy']);

Route::prefix('hoc-vien')->middleware(['auth:sanctum'])->group(function () {
    // ... (Các route khác)

    // Route cho Ví Điện Tử (Wallet)
    Route::prefix('wallet')->controller(ViienController::class)->group(function () {
        Route::get('balance', 'getBalance');
        Route::post('deposit', 'deposit'); // Giả lập nạp tiền
    });

    // Route Mua Khóa Học (Cập nhật)
    Route::post('mua-khoa-hoc', [DangKyKhoaHocController::class, 'muaKhoaHoc']);
    Route::get('khoa-hoc-dang-ki', [DangKyKhoaHocController::class, 'getRegisteredCourses']);
});

Route::get('/admin/giao-dich', [GiaoDichController::class, 'danhSachGiaoDich']);
Route::get('/admin/giao-dich', [DangKyKhoaHocController::class, 'danhSachGiaoDich']);
Route::get('/admin/thong-ke', [ThongKeController::class, 'index']);

Route::prefix('admin/bai-hoc')->group(function () {
    Route::get('/data', [BaiHocController::class, 'getData']);       // Lấy danh sách
    Route::post('/create', [BaiHocController::class, 'store']);      // Thêm mới
    Route::post('/update', [BaiHocController::class, 'update']);     // Cập nhật (dùng POST vì form-data)
    Route::post('/delete', [BaiHocController::class, 'destroy']);    // Xóa
    Route::get('/edit/{id}', [BaiHocController::class, 'edit']);     // Lấy 1 bài
});

// --- QUẢN LÝ CÂU HỎI TRẮC NGHIỆM ---
Route::prefix('admin/cau-hoi')->group(function () {
    Route::get('/data', [CauHoiController::class, 'getData']);
    Route::post('/create', [CauHoiController::class, 'store']);
    Route::post('/update', [CauHoiController::class, 'update']);
    Route::post('/delete', [CauHoiController::class, 'destroy']);
    Route::get('/edit/{id}', [CauHoiController::class, 'edit']);
});

Route::post('/chat-ai', [ChatBotController::class, 'chat']);


