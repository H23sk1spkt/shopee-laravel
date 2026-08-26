<?php

namespace App\Http\Requests\api;

class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'max:100|required',
            'email' => 'email|max:100|required',
            'password' => 'max:100',
            'password-c' => 'max:100|same:password',
            'phone' => 'max:11|required',
            'avatar' => 'image|mimes:jpg,jpeg,png|max:2024',
            "id_country" => "required"
        ];
    }
    public function messages()
    {
        return [
            'max' => ':attribute ko duoc vuot qua :max ki tu hoac dung luong',
            'mimes' => ':attribute phải có đuoi từ png,jpeg,jpg ',
            'required' => ":attribute ko dc de trong",
            'same' => ':same mật khẩu và xác nhận mật khẩu phải khớp với nhau'
        ];
    }
}
