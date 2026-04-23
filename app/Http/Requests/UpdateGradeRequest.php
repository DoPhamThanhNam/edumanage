<?php

namespace App\Http\Requests;

class UpdateGradeRequest extends StoreGradeRequest
{
    public function rules(): array
    {
        return parent::rules();
    }
}
