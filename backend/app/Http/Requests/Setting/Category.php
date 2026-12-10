<?php

namespace App\Http\Requests\Setting;

use App\Abstracts\Http\FormRequest;

class Category extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'color' => 'required|string',
        ];

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] = 'required';
        } else {
            $rules['name'] = 'required';
        }

        if ((request()->is(company_id()."/api/*") || !isCategoryOfSpecificType())) {
            $rules['type'] = 'string';
        }
        return $rules;
    }
}
