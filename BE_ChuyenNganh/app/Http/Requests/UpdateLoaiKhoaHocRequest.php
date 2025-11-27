<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Import Rule

class UpdateLoaiKhoaHocRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Lấy ID của khóa học đang được cập nhật.
        // Ưu tiên lấy từ route, nếu không có, lấy từ request body (input).
        $courseId = $this->route('id') ?? $this->input('id');

        return [
            'id' => 'required|exists:loai_khoa_hocs,id', // Đảm bảo ID tồn tại
            'ten_khoa_hoc' => [
                'required',
                'string',
                'min:4',
                // FIX LỖI: Loại trừ bản ghi hiện tại (được xác định bằng $courseId)
                Rule::unique('loai_khoa_hocs', 'ten_khoa_hoc')->ignore($courseId, 'id'),
            ],

            // Validation cho các trường khác:
            'hinh_anh'       => 'required|string|url',
            'mo_ta_ngan'     => 'required|min:10',
            'gia'            => 'required|numeric|min:0',
            'trinh_do'       => 'required|string', // Sửa lỗi cú pháp '|'
            'thoi_gian'      => 'required|string', // Sửa lỗi cú pháp '|'
            'hoc_duoc_gi'    => 'required|min:10',
            'noi_dung'       => 'required|string',
            'mo_ta'          => 'required|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_khoa_hoc.required'  => 'Tên khóa học không được để trống',
            'ten_khoa_hoc.min'        => 'Tên khóa học ít nhất phải 4 ký tự',
            'ten_khoa_hoc.unique'     => 'Tên khóa học này đã được sử dụng.',

            'hinh_anh.required'       => 'Hình ảnh không được để trống',
            'hinh_anh.url'            => 'Hình ảnh phải là một link (URL) hợp lệ',

            'mo_ta_ngan.required'     => 'Mô tả ngắn không được để trống',
            'mo_ta_ngan.min'          => 'Mô tả ngắn ít nhất 10 ký tự',

            'gia.required'            => 'Giá khóa học không được để trống',
            'gia.numeric'             => 'Giá phải là số',
            'gia.min'                 => 'Giá phải lớn hơn hoặc bằng 0',

            'trinh_do.required'       => 'Trình độ không được để trống',
            'trinh_do.string'         => 'Trình độ phải là chữ',


            'thoi_gian.required'      => 'Thời gian không được để trống',
            'thoi_gian.string'        => 'Thời gian phải là chữ',


            'hoc_duoc_gi.required'    => 'Bạn cần nhập nội dung học được',
            'hoc_duoc_gi.min'         => 'Nội dung học được ít nhất 10 ký tự',

            'noi_dung.required'       => 'Nội dung không được để trống',
            'noi_dung.string'         => 'Nội dung phải là một chuỗi (JSON)',

            'mo_ta.required'          => 'Mô tả chi tiết không được để trống',
            'mo_ta.min'               => 'Mô tả chi tiết ít nhất 10 ký tự',

            'id.required'             => 'ID khóa học không được để trống (Lỗi hệ thống).',
            'id.exists'               => 'Khóa học cần cập nhật không tồn tại.',
        ];
    }
}
