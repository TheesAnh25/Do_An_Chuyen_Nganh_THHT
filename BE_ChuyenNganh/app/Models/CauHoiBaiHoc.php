<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CauHoiBaiHoc extends Model
{
    use HasFactory;

    // 1. Khai báo đúng tên bảng trong Database
    protected $table = 'cau_hoi_bai_hocs';

    // 2. Cho phép thêm dữ liệu hàng loạt
    protected $fillable = [
        'id_bai_hoc',
        'cau_hoi',
        'lua_chon',
        'dap_an_dung'
    ];

    // 3. Quan trọng: Khai báo mối quan hệ ngược về Bài Học
    // Để câu lệnh ->with('baiHoc') trong Controller hoạt động được
    public function baiHoc()
    {
        return $this->belongsTo(BaiHoc::class, 'id_bai_hoc');
    }
}
