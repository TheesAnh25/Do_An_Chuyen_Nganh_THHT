<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DangKyKhoaHoc;
use App\Models\KhachHang;
use App\Models\LoaiKhoaHoc;
use Illuminate\Support\Str;

class DangKyKhoaHocSeeder extends Seeder
{
    /**
     * Chạy seeders cho Đăng Ký Khóa Học.
     */
    public function run(): void
    {
        // Lấy ID Khách hàng và Khóa học đã tạo ở trên
        $hocVien = KhachHang::where('email', 'hocvien1@devtalk.com')->first();
        $jsCourse = LoaiKhoaHoc::where('ma_khoa_hoc', 'JSADV02')->first();
        $htmlCourse = LoaiKhoaHoc::where('ma_khoa_hoc', 'HTMLCSS01')->first();

        if ($hocVien && $jsCourse && $htmlCourse) {
            // 1. Tạo bản ghi đã thanh toán (trạng thái = 1)
            DangKyKhoaHoc::create([
                'id_khach_hang' => $hocVien->id,
                'id_khoa_hoc' => $jsCourse->id,
                'ma_giao_dich' => 'DTK-' . Str::upper(Str::random(10)),
                'gia_thanh_toan' => 50.00,
                'trang_thai_thanh_toan' => 1, // Đã thanh toán
            ]);

            // 2. Tạo bản ghi đang chờ thanh toán (trạng thái = 0)
            DangKyKhoaHoc::create([
                'id_khach_hang' => $hocVien->id,
                'id_khoa_hoc' => $htmlCourse->id,
                'ma_giao_dich' => 'DTK-' . Str::upper(Str::random(10)),
                'gia_thanh_toan' => 0.00,
                'trang_thai_thanh_toan' => 0, // Chờ thanh toán
            ]);
            DangKyKhoaHoc::create([
                'id_khach_hang' => $hocVien->id,
                'id_khoa_hoc' => $htmlCourse->id,
                'ma_giao_dich' => 'DTK-' . Str::upper(Str::random(10)),
                'gia_thanh_toan' => 200,
                'trang_thai_thanh_toan' => 1, // Chờ thanh toán
            ]);
            DangKyKhoaHoc::create([
                'id_khach_hang' => $hocVien->id,
                'id_khoa_hoc' => $htmlCourse->id,
                'ma_giao_dich' => 'DTK-' . Str::upper(Str::random(10)),
                'gia_thanh_toan' => 100,
                'trang_thai_thanh_toan' => 0, // Chờ thanh toán
            ]);

            DangKyKhoaHoc::create([
                'id_khach_hang' => 1,
                'id_khoa_hoc' => 1,
                'ma_giao_dich' => 'TX-0001',
                'gia_thanh_toan' => 500000,
                'trang_thai_thanh_toan' => 'completed',
                'phuong_thuc' => 'vnpay',
                'ngay_dang_ky' => now(),
            ]);
        }
    }
}
