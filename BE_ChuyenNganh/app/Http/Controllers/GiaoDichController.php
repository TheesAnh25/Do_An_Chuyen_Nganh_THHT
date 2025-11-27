<?php

namespace App\Http\Controllers;

use App\Models\DangKyKhoaHoc;
use Illuminate\Http\Request;
 use App\Models\DangKy;

class GiaoDichController extends Controller
{


public function danhSachGiaoDich()
{
    // Lấy danh sách đăng ký, kèm thông tin Khách hàng và Khóa học
    // Sắp xếp mới nhất lên đầu
    $giaoDichs = DangKyKhoaHoc::with(['khachHang', 'khoaHoc'])
                ->orderBy('created_at', 'desc')
                ->get();

    // Format dữ liệu cho đẹp trước khi gửi về Vue
    $data = $giaoDichs->map(function($item) {
        return [
            'id'              => $item->id,
            'date'            => $item->created_at->format('d/m/Y H:i'), // Format ngày
            'courseCode'      => $item->khoaHoc->ma_khoa_hoc ?? 'N/A',   // Mã khóa học
            'courseName'      => $item->khoaHoc->ten_khoa_hoc ?? 'Không xác định',
            'account'         => $item->khachHang->ten_tai_khoan ?? 'Khách vãng lai', // Tên user
            'email'           => $item->khachHang->email ?? '',
            'amount'          => $item->so_tien, // Số tiền
            'transactionCode' => $item->ma_giao_dich, // Mã GD (VD: DTK-12345)
            'status'          => $item->trang_thai // 1: Đã thanh toán, 2: Hoàn tiền, 0: Chờ
        ];
    });

    return response()->json([
        'status' => 1,
        'data'   => $data
    ]);
}
}
