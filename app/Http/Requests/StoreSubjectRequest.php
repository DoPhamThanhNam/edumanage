<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code',
            'credits' => 'required|integer|min:1|max:10',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên môn học không được để trống.',
            'name.string' => 'Tên môn học phải là chuỗi ký tự.',
            'name.max' => 'Tên môn học không được vượt quá 255 ký tự.',
            'code.required' => 'Mã môn học không được để trống.',
            'code.string' => 'Mã môn học phải là chuỗi ký tự.',
            'code.max' => 'Mã môn học không được vượt quá 20 ký tự.',
            'code.unique' => 'Mã môn học đã tồn tại trong hệ thống.',
            'credits.required' => 'Số tín chỉ không được để trống.',
            'credits.integer' => 'Số tín chỉ phải là số nguyên.',
            'credits.min' => 'Số tín chỉ phải ít nhất là 1.',
            'credits.max' => 'Số tín chỉ không được vượt quá 10.',
            'department_id.required' => 'Khoa không được để trống.',
            'department_id.exists' => 'Khoa được chọn không tồn tại.',
            'description.string' => 'Mô tả phải là chuỗi ký tự.',
        ];
    }
}
