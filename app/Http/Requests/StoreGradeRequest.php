<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'midterm_score' => 'nullable|numeric|min:0|max:10',
            'final_score' => 'nullable|numeric|min:0|max:10',
            'semester' => 'required|string|max:20',
            'academic_year' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Sinh viên không được để trống.',
            'student_id.exists' => 'Sinh viên được chọn không tồn tại.',
            'subject_id.required' => 'Môn học không được để trống.',
            'subject_id.exists' => 'Môn học được chọn không tồn tại.',
            'midterm_score.numeric' => 'Điểm giữa kỳ phải là số.',
            'midterm_score.min' => 'Điểm giữa kỳ không được nhỏ hơn 0.',
            'midterm_score.max' => 'Điểm giữa kỳ không được lớn hơn 10.',
            'final_score.numeric' => 'Điểm cuối kỳ phải là số.',
            'final_score.min' => 'Điểm cuối kỳ không được nhỏ hơn 0.',
            'final_score.max' => 'Điểm cuối kỳ không được lớn hơn 10.',
            'semester.required' => 'Học kỳ không được để trống.',
            'semester.string' => 'Học kỳ phải là chuỗi ký tự.',
            'semester.max' => 'Học kỳ không được vượt quá 20 ký tự.',
            'academic_year.required' => 'Năm học không được để trống.',
            'academic_year.string' => 'Năm học phải là chuỗi ký tự.',
            'academic_year.max' => 'Năm học không được vượt quá 20 ký tự.',
        ];
    }
}
