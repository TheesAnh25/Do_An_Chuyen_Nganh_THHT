<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DangKyKhoaHoc extends Model
{
    use HasFactory;

    protected $table = 'dang_ky_khoa_hocs';

    protected $fillable = [
        'id_khach_hang',
        'id_khoa_hoc',
        'ma_giao_dich',
        'gia_thanh_toan',
        'trang_thai_thanh_toan',
        'phuong_thuc',
        'ngay_dang_ky',
    ];

    protected $casts = [
        'ngay_dang_ky' => 'datetime',
        'gia_thanh_toan' => 'decimal:2',
    ];

    public function khoaHoc()
    {
        return $this->belongsTo(\App\Models\LoaiKhoaHoc::class, 'id_khoa_hoc', 'id');
    }

    public function khachHang()
    {
        return $this->belongsTo(\App\Models\KhachHang::class, 'id_khach_hang', 'id');
    }

}
