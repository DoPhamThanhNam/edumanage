<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:users,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:50',
            'semester' => 'required|string|max:20',
            'academic_year' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'class_id.required' => 'Lớp không được để trống.',
            'class_id.exists' => 'Lớp được chọn không tồn tại.',
            'subject_id.required' => 'Môn học không được để trống.',
            'subject_id.exists' => 'Môn học được chọn không tồn tại.',
            'teacher_id.required' => 'Giảng viên không được để trống.',
            'teacher_id.exists' => 'Giảng viên được chọn không tồn tại.',
            'day_of_week.required' => 'Ngày trong tuần không được để trống.',
            'day_of_week.in' => 'Ngày trong tuần không hợp lệ.',
            'start_time.required' => 'Giờ bắt đầu không được để trống.',
            'start_time.date_format' => 'Giờ bắt đầu phải có định dạng HH:mm.',
            'end_time.required' => 'Giờ kết thúc không được để trống.',
            'end_time.date_format' => 'Giờ kết thúc phải có định dạng HH:mm.',
            'end_time.after' => 'Giờ kết thúc phải sau giờ bắt đầu.',
            'room.required' => 'Phòng học không được để trống.',
            'room.string' => 'Phòng học phải là chuỗi ký tự.',
            'room.max' => 'Phòng học không được vượt quá 50 ký tự.',
            'semester.required' => 'Học kỳ không được để trống.',
            'semester.string' => 'Học kỳ phải là chuỗi ký tự.',
            'semester.max' => 'Học kỳ không được vượt quá 20 ký tự.',
            'academic_year.required' => 'Năm học không được để trống.',
            'academic_year.string' => 'Năm học phải là chuỗi ký tự.',
            'academic_year.max' => 'Năm học không được vượt quá 20 ký tự.',
        ];
    }
}
