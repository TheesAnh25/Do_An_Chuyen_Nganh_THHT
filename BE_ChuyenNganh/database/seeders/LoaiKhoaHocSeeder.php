<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LoaiKhoaHoc;

class LoaiKhoaHocSeeder extends Seeder
{
    /**
     * Chạy seeders cho Khóa Học.
     */
    public function run(): void
    {
        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'HTML & CSS Cơ Bản',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Nắm vững cấu trúc và kiểu dáng trang web.',
            'gia' => 0.00,
            'trinh_do' => 'Người mới bắt đầu',
            'thoi_gian' => '40 Giờ',
            'hoc_duoc_gi' => "Tạo cấu trúc web\nTạo kiểu CSS\nThiết kế responsive",
            'noi_dung' => json_encode([
                ['type' => 'chapter', 'title' => 'Chương 1: Giới thiệu'],
                ['type' => 'lesson', 'title' => 'Bài 1.1: HTML là gì?'],
            ]),
            'mo_ta' => 'Khóa học miễn phí dành cho người mới bắt đầu lập trình web.',
            'ma_khoa_hoc' => 'HTMLCSS01',
        ]);

        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'JavaScript Nâng Cao',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Kỹ thuật lập trình và DOM Manipulation.',
            'gia' => 50.00,
            'trinh_do' => 'Trung cấp',
            'thoi_gian' => '120 Giờ',
            'hoc_duoc_gi' => "Lập trình hướng đối tượng\nLàm việc với API\nThao tác DOM",
            'noi_dung' => json_encode([]),
            'mo_ta' => 'Khóa học tập trung vào JavaScript ES6 và các kỹ thuật hiện đại.',
            'ma_khoa_hoc' => 'JSADV02',
        ]);
        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'JavaScript Nâng Cao',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Kỹ thuật lập trình và DOM Manipulation.',
            'gia' => 50.00,
            'trinh_do' => 'Trung cấp',
            'thoi_gian' => '120 Giờ',
            'hoc_duoc_gi' => "Lập trình hướng đối tượng\nLàm việc với API\nThao tác DOM",
            'noi_dung' => json_encode([]),
            'mo_ta' => 'Khóa học tập trung vào JavaScript ES6 và các kỹ thuật hiện đại.',
            'ma_khoa_hoc' => 'JSADV03',
        ]);
        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'JavaScript Nâng Cao',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Kỹ thuật lập trình và DOM Manipulation.',
            'gia' => 50.00,
            'trinh_do' => 'Trung cấp',
            'thoi_gian' => '120 Giờ',
            'hoc_duoc_gi' => "Lập trình hướng đối tượng\nLàm việc với API\nThao tác DOM",
            'noi_dung' => json_encode([]),
            'mo_ta' => 'Khóa học tập trung vào JavaScript ES6 và các kỹ thuật hiện đại.',
            'ma_khoa_hoc' => 'JSADV04',
        ]);
        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'JavaScript Nâng Cao',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Kỹ thuật lập trình và DOM Manipulation.',
            'gia' => 50.00,
            'trinh_do' => 'Trung cấp',
            'thoi_gian' => '120 Giờ',
            'hoc_duoc_gi' => "Lập trình hướng đối tượng\nLàm việc với API\nThao tác DOM",
            'noi_dung' => json_encode([]),
            'mo_ta' => 'Khóa học tập trung vào JavaScript ES6 và các kỹ thuật hiện đại.',
            'ma_khoa_hoc' => 'JSADV05',
        ]);
        LoaiKhoaHoc::create([
            'ten_khoa_hoc' => 'JavaScript Nâng Cao',
            'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCc9gNLXiDi1ht1o7wCEN9FMrcfQSNKyvWIA&s',
            'mo_ta_ngan' => 'Kỹ thuật lập trình và DOM Manipulation.',
            'gia' => 50.00,
            'trinh_do' => 'Trung cấp',
            'thoi_gian' => '120 Giờ',
            'hoc_duoc_gi' => "Lập trình hướng đối tượng\nLàm việc với API\nThao tác DOM",
            'noi_dung' => json_encode([]),
            'mo_ta' => 'Khóa học tập trung vào JavaScript ES6 và các kỹ thuật hiện đại.',
            'ma_khoa_hoc' => 'JSADV06',
        ]);
    }
}
