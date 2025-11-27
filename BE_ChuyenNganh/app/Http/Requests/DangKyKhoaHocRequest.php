<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangKyKhoaHocRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Trả về TRUE để cho phép request đi tiếp, vì route đã được bảo vệ
        return true;
    }

    public function rules(): array
    {
        return [
            // FIX: PHẢI CHỈ ĐỊNH RÕ TÊN BẢNG LÀ loai_khoa_hocs
            // Nếu không, Laravel sẽ tìm bảng 'khoa_hocs' (lỗi 1146)
            'id_khoa_hoc' => 'required|integer|exists:loai_khoa_hocs,id',
            'gia_khoa_hoc' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'id_khoa_hoc.required' => 'Mã khóa học không được để trống.',
            'id_khoa_hoc.exists' => 'Khóa học không tồn tại. (Lỗi DB)',
            'gia_khoa_hoc.required' => 'Giá khóa học không được để trống.',
            'gia_khoa_hoc.numeric' => 'Giá khóa học phải là số.',
        ];
    }
}
