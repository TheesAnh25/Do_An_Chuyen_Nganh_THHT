<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    protected $table = 'danh_gias';
    protected $fillable = ['id_khach_hang', 'id_khoa_hoc', 'so_sao', 'noi_dung'];

    // Liên kết với Khách hàng để lấy tên và avatar
    public function khach_hang() {
        return $this->belongsTo(KhachHang::class, 'id_khach_hang', 'id');
    }

    // Liên kết với Khóa học
    public function khoa_hoc() {
        return $this->belongsTo(LoaiKhoaHoc::class, 'id_khoa_hoc', 'id');
    }
}
