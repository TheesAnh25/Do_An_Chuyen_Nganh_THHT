<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiangVien extends Model
{
    protected $table = 'giang_viens';
    protected $fillable = ['ten_giang_vien', 'avatar', 'chuyen_mon', 'email', 'mo_ta'];

    // Một giảng viên có nhiều khóa học
    public function khoaHocs()
    {
        return $this->hasMany(LoaiKhoaHoc::class, 'giang_vien_id');
    }
}
