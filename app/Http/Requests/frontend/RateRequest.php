<?php

namespace App\Http\Requests\frontend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RateRequest extends FormRequest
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
            'rate' => 'required|max:5',
            'id_blog' => 'required',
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
