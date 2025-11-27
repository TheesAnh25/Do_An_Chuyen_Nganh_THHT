<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class KhachHang extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'khach_hangs'; // <-- đã có ;

    protected $fillable = [
        'ten_tai_khoan',
        'password',
        'email',
        'role',
        'so_dien_thoai',
        'ho_ten',
        'gioi_thieu_ngan',
        'anh_dai_dien',
        'balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function dangKy()
    {
        return $this->hasMany(\App\Models\DangKyKhoaHoc::class, 'id_khach_hang', 'id');
    }
}
