<?php

namespace App\Http\Requests\frontend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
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
            'cmt' => 'required',
            'id_blog' => 'required',
            'level'=> 'required'
        ];
    }
    public function messages()
    {
        return [
            'max' => ':attribute ko duoc vuot qua gia tri :max',
            'required' => ":attribute ko duoc de trong"
        ];
    }
}
