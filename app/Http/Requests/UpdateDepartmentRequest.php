<?php

namespace App\Http\Requests;

class UpdateDepartmentRequest extends StoreDepartmentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['code'] = 'required|string|max:20|unique:departments,code,' . $this->route('department');

        return $rules;
    }
}
