<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoaiKhoaHocRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
    {
        return [
            'ten_khoa_hoc'   => 'required|min:4',

            // Sửa 1: Đổi thành 'required|url' để kiểm tra link
            'hinh_anh'       => 'required|string|url',

            'mo_ta_ngan'     => 'required|min:10',
            'gia'            => 'required|numeric|min:0',
            'trinh_do'       => 'required|',
            'thoi_gian'      => 'required|',
            'hoc_duoc_gi'    => 'required|min:10',

            // Sửa 2: Xóa 'min:100' và thêm 'string' để chấp nhận JSON
            'noi_dung'       => 'required|string',

            'mo_ta'          => 'required|min:10',
        ];
    }

   public function messages()
    {
        return [
            'ten_khoa_hoc.required'   => 'Tên khóa học không được để trống',
            'ten_khoa_hoc.min'        => 'Tên khóa học ít nhất phải 4 ký tự',


            // Sửa 1: Cập nhật message cho 'url'
            'hinh_anh.required'       => 'Hình ảnh không được để trống',
            'hinh_anh.url'            => 'Hình ảnh phải là một link (URL) hợp lệ',
            'hinh_anh.string'         => 'Hình ảnh phải là một link (URL) hợp lệ',

            'mo_ta_ngan.required'     => 'Mô tả ngắn không được để trống',
            'mo_ta_ngan.min'          => 'Mô tả ngắn ít nhất 10 ký tự',

            'gia.required'            => 'Giá không được để trống',
            'gia.numeric'             => 'Giá phải là số',
            'gia.min'                 => 'Giá phải lớn hơn hoặc bằng 0',

            'trinh_do.required'       => 'Trình độ không được để trống',
            'trinh_do.string'         => 'Trình độ phải là chữ',


            'thoi_gian.required'      => 'Thời gian không được để trống',
            'thoi_gian.string'        => 'Thời gian phải là chữ',


            'hoc_duoc_gi.required'    => 'Bạn cần nhập nội dung học được',
            'hoc_duoc_gi.min'         => 'Nội dung học được ít nhất 10 ký tự',

            // Sửa 2: Xóa message cho 'min:100'
            'noi_dung.required'       => 'Nội dung không được để trống',
            'noi_dung.string'         => 'Nội dung phải là một chuỗi (JSON)',

            'mo_ta.required'          => 'Mô tả chi tiết không được để trống',
            'mo_ta.min'               => 'Mô tả chi tiết ít nhất 10 ký tự',
        ];
    }
}
