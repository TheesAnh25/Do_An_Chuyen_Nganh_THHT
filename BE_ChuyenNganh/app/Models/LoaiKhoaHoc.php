<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Đã thêm
use Illuminate\Database\Eloquent\Model;

class LoaiKhoaHoc extends Model
{
    use HasFactory; // Đã thêm

    protected $table = 'loai_khoa_hocs';

    // Đảm bảo cột khóa chính là 'id' (mặc định)
    protected $fillable = [
        'ten_khoa_hoc',
        'hinh_anh',
        'mo_ta_ngan',
        'gia',
        'trinh_do',
        'thoi_gian',
        'hoc_duoc_gi',
        'noi_dung',
        'mo_ta',
        'ma_khoa_hoc',
    ];

    public function giangVien()
    {
        // 'giang_vien_id' là tên cột trong bảng loai_khoa_hoc
        return $this->belongsTo(GiangVien::class, 'giang_vien_id');
    }
}
