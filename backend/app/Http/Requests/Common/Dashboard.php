<?php

namespace App\Http\Requests\Common;

use App\Abstracts\Http\FormRequest;

class Dashboard extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'users' => 'required|array',
            //'enabled' => 'integer|boolean',
        ];

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] = 'required';
        } else {
            $rules['name'] = 'required|string';
        }

        return $rules;
    }
}
