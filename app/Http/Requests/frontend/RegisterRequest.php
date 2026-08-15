<?php

namespace App\Http\Requests\frontend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'password' => 'required|max:100',
            'password-c' => 'required|max:100',
            'phone' => 'required|max:11',
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2024',
            "id_country" => "required",
        ];
    }
    public function messages()
    {
        return [
            'max' => ':attribute ko duoc vuot qua :max ki tu hoac dung luong',
            'mimes' => ':attribute phải có đuoi từ png,jpeg,jpg ',
            'required' => ":attribute ko duoc de trong"
        ];
    }
}
