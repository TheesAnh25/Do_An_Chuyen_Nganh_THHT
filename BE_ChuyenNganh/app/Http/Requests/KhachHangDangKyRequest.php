<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangDangKyRequest extends FormRequest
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
            'ten_tai_khoan'     => "required|min:4|max:50",
            'password'          => "required|min:6|max:30",
            'so_dien_thoai'     => "required|digits:10",

            'email' => [
                'required',
                'email',
                'unique:khach_hangs,email',
                'regex:/.+@gmail\.com$/i',
            ],
        ];
    }
    public function messages()
    {
        return [
            'ten_tai_khoan.*'     => "Tên tài khoản phải từ 4 đến 50 ký tự",
            'email.email'         => "Email không đúng định dạng",
            'email.required'      => "Nhập địa chỉ email",
            'password.*'          => "Nhập mật khẩu từ 6 đến 30 ký tự",
            'so_dien_thoai.*'     => "Số điện thoại phải đủ 10 chữ số.",

            'email.unique' => 'Email này đã được sử dụng. Vui lòng chọn Email khác.',
            'email.regex' => 'Email phải có định dạng @gmail.com.',
        ];
    }
}
