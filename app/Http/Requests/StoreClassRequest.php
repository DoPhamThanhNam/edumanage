<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:classes,code',
            'department_id' => 'required|exists:departments,id',
            'academic_year' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên lớp không được để trống.',
            'name.string' => 'Tên lớp phải là chuỗi ký tự.',
            'name.max' => 'Tên lớp không được vượt quá 255 ký tự.',
            'code.required' => 'Mã lớp không được để trống.',
            'code.string' => 'Mã lớp phải là chuỗi ký tự.',
            'code.max' => 'Mã lớp không được vượt quá 20 ký tự.',
            'code.unique' => 'Mã lớp đã tồn tại trong hệ thống.',
            'department_id.required' => 'Khoa không được để trống.',
            'department_id.exists' => 'Khoa được chọn không tồn tại.',
            'academic_year.required' => 'Năm học không được để trống.',
            'academic_year.string' => 'Năm học phải là chuỗi ký tự.',
            'academic_year.max' => 'Năm học không được vượt quá 20 ký tự.',
        ];
    }
}
