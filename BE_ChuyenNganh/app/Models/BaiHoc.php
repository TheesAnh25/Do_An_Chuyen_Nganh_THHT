<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaiHoc extends Model
{
    use HasFactory;

    // Nếu tên bảng của bạn là 'bai_hocs' thì không cần dòng này.
    // Nhưng nếu bạn đổi tên bảng khác chuẩn Laravel, hãy thêm:
    // protected $table = 'bai_hocs';

    protected $guarded = []; // Cho phép insert tất cả cột

    // --- THÊM ĐOẠN NÀY ĐỂ KHẮC PHỤC LỖI ---
    public function cauHois()
    {
        // Một Bài học có NHIỀU Câu hỏi (hasMany)
        // Tham số thứ 2 'id_bai_hoc' là khóa ngoại trong bảng cau_hoi_bai_hocs
        return $this->hasMany(CauHoiBaiHoc::class, 'id_bai_hoc');
    }

    public function khoaHoc()
    {
        return $this->belongsTo(LoaiKhoaHoc::class, 'id_khoa_hoc');
    }
}
