<?php

namespace App\Http\Requests;

class UpdateSubjectRequest extends StoreSubjectRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['code'] = 'required|string|max:20|unique:subjects,code,' . $this->route('subject');

        return $rules;
    }
}
