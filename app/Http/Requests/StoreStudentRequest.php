<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_code' => 'required|string|max:20|unique:students,student_code',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string|max:500',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:active,inactive,graduated',
        ];
    }

    public function messages(): array
    {
        return [
            'student_code.required' => 'Mã sinh viên không được để trống.',
            'student_code.string' => 'Mã sinh viên phải là chuỗi ký tự.',
            'student_code.max' => 'Mã sinh viên không được vượt quá 20 ký tự.',
            'student_code.unique' => 'Mã sinh viên đã tồn tại trong hệ thống.',
            'full_name.required' => 'Họ tên không được để trống.',
            'full_name.string' => 'Họ tên phải là chuỗi ký tự.',
            'full_name.max' => 'Họ tên không được vượt quá 255 ký tự.',
            'email.required' => 'Email không được để trống.',
            'email.email' => 'Email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 255 ký tự.',
            'phone.string' => 'Số điện thoại phải là chuỗi ký tự.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'gender.required' => 'Giới tính không được để trống.',
            'gender.in' => 'Giới tính phải là nam hoặc nữ.',
            'date_of_birth.required' => 'Ngày sinh không được để trống.',
            'date_of_birth.date' => 'Ngày sinh không đúng định dạng.',
            'address.string' => 'Địa chỉ phải là chuỗi ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 500 ký tự.',
            'class_id.required' => 'Lớp không được để trống.',
            'class_id.exists' => 'Lớp được chọn không tồn tại.',
            'status.required' => 'Trạng thái không được để trống.',
            'status.in' => 'Trạng thái phải là đang học, nghỉ học hoặc đã tốt nghiệp.',
        ];
    }
}
