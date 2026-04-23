<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên khoa không được để trống.',
            'name.string' => 'Tên khoa phải là chuỗi ký tự.',
            'name.max' => 'Tên khoa không được vượt quá 255 ký tự.',
            'code.required' => 'Mã khoa không được để trống.',
            'code.string' => 'Mã khoa phải là chuỗi ký tự.',
            'code.max' => 'Mã khoa không được vượt quá 20 ký tự.',
            'code.unique' => 'Mã khoa đã tồn tại trong hệ thống.',
            'description.string' => 'Mô tả phải là chuỗi ký tự.',
        ];
    }
}
