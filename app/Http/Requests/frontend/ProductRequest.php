<?php

namespace App\Http\Requests\frontend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ProductRequest extends FormRequest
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
        $rules= [
            'name' => 'required|max:100',
            'price' => 'required|max:100',
            'id_category' => 'required',
            'id_brand' => 'required',
            'sale' => 'max:100',
            'company' => 'required|max:100',
            "detail" => "required|max:255",
        ];
        if($this->isMethod('post')){
            $rules['avatar'] = 'required|array|max:3';
            //validate nhiều ảnh
            $rules['avatar.*'] = 'required|image|mimes:jpg,jpeg,png|max:1024';
        }
        else {
            $rules['avatar'] = 'array|max:3';
            //validate nhiều ảnh
            $rules['avatar.*'] = 'image|mimes:jpg,jpeg,png|max:1024';
        }
        return $rules;
    }
    public function messages()
    {
        return [
            'max' => ':attribute ko duoc vuot qua :max ki tu hoac dung luong',
            'mimes' => ':attribute phải có đuoi từ png,jpeg,jpg ',
            'required' => ":attribute ko dc de trong"
        ];
    }
}
