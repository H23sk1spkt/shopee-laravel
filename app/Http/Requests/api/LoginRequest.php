<?php

namespace App\Http\Requests\api;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
           'email' => 'required|email',
            'password' => 'required',
        ];
    }
}
