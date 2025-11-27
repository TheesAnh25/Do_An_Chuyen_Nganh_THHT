<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KhachHang;
use Illuminate\Support\Facades\Hash;

class KhachHangSeeder extends Seeder
{
    /**
     * Chạy seeders cho Khách Hàng.
     */
    public function run(): void
    {
        // 1. Tạo tài khoản ADMIN (type_account = 1)
        KhachHang::create([
            'ten_tai_khoan' => 'Trần Thế Anh',
            'ho_ten' => 'Trần Thế Anh',
            'email' => 'admin@devtalk.com',
            'password' => Hash::make('123456'),
            'so_dien_thoai' => '0901112222',
            'type_account' => 1, // Admin
            'is_active' => 1,
            'gioi_thieu_ngan' => 'Quản trị viên hệ thống F3-DevTalk',
            'anh_dai_dien' => 'avatars/admin.jpg',
        ]);

        // 2. Tạo tài khoản HỌC VIÊN (type_account = 0)
        KhachHang::create([
            'ten_tai_khoan' => 'hocvien1',
            'ho_ten' => 'Nguyễn Văn Học',
            'email' => 'hocvien1@devtalk.com',
            'password' => Hash::make('123456'),
            'so_dien_thoai' => '0919998888',
            'type_account' => 0, // Học viên thường
            'is_active' => 1,
            'gioi_thieu_ngan' => 'Tôi là học viên đầu tiên.',
        ]);

        KhachHang::create([
            'ten_tai_khoan' => 'trantheanh',
            'ho_ten' => 'Trần Thế Anh',
            'email' => 'trantheanh@gmail.com',
            'password' => Hash::make('123456'),
            'so_dien_thoai' => '0395724341',
            'type_account' => 0, // Học viên thường
            'is_active' => 1,
            'gioi_thieu_ngan' => 'Tôi là học viên đầu tiên.',
        ]);
        KhachHang::create([
            'ten_tai_khoan' => 'theanh',
            'ho_ten' => 'Trần Thế Anh',
            'email' => 'theanhh@gmail.com',
            'password' => Hash::make('123456'),
            'so_dien_thoai' => '0123456789',
            'type_account' => 0, // Học viên thường
            'is_active' => 1,
            'gioi_thieu_ngan' => 'Tôi là học viên đầu tiên.',
        ]);
    }
}
