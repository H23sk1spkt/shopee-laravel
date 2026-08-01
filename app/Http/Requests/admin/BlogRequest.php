<?php

namespace App\Http\Requests\admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class BlogRequest extends FormRequest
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
            'title' => 'required|max:255',
            'image' => 'max:2024|mimes:jpg,jpeg,png',
            'description' => 'required|max:100',
            'content' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'max' => ':attribute ko duoc vuot qua :max ki tu hoac dung luong',
            'mimes' => ':attribute ko duoc vuot qua 1gb dung luong',
            'required' => ':attribute ko duoc de trong '
        ];
    }
}
