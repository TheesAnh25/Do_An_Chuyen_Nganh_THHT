<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KhachHang; // Import Model KhachHang
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Định nghĩa thông tin Admin
        $adminEmail = 'theanh@admin.com';
        $adminName = 'Trần Thế Anh';

        // 2. Kiểm tra nếu tài khoản Admin đã tồn tại
        $admin = KhachHang::where('email', $adminEmail)->first();

        if (is_null($admin)) {
            // 3. Tạo mới tài khoản Admin
            KhachHang::create([
                'ten_tai_khoan' => $adminName,
                'email'         => $adminEmail,
                'password'      => Hash::make('123456'), // Mật khẩu mặc định: 123456
                'so_dien_thoai' => '0901234567',
                'role'          => 2, // 🚨 QUAN TRỌNG: Đặt role là 2 (Admin)
                // Các trường khác có thể để trống hoặc thêm giá trị mặc định
            ]);
            $this->command->info('Tài khoản Admin đã được tạo thành công!');
            $this->command->info('Email: ' . $adminEmail);
            $this->command->info('Mật khẩu: 123456');
        } else {
            $this->command->warn('Tài khoản Admin đã tồn tại trong database. Bỏ qua việc tạo mới.');
        }
    }
}
