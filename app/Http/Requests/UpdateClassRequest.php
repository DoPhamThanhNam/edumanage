<?php

namespace App\Http\Requests;

class UpdateClassRequest extends StoreClassRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['code'] = 'required|string|max:20|unique:classes,code,' . $this->route('class');

        return $rules;
    }
}
