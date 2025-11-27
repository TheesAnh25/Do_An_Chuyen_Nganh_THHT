<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KhachHangSeeder::class,     // 1. Tạo tài khoản người dùng
            LoaiKhoaHocSeeder::class,   // 2. Tạo khóa học
            DangKyKhoaHocSeeder::class, // 3. Đăng ký khóa học cho người dùng
            AdminSeeder::class,
        ]);
    }
}
