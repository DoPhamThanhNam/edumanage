<?php

namespace App\Http\Requests;

class UpdateStudentRequest extends StoreStudentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['student_code'] = 'required|string|max:20|unique:students,student_code,' . $this->route('student');

        return $rules;
    }
}
