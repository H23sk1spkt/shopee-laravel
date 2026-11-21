<?php

namespace App\Http\Requests\api;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|confirmed',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'id_country' => 'required|integer',
            'avatar' => 'required|mimes:jpg,jpeg,png|max:2024',
        ];
    }
}
