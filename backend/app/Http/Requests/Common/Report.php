<?php

namespace App\Http\Requests\Common;

use App\Abstracts\Http\FormRequest;

class Report extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'nullable',
            'name.' . str_replace("-", "_", app()->getLocale()) . '' => 'required',
            'description' => 'nullable',
            'description.' . str_replace("-", "_", app()->getLocale()) . '' => 'required',
            'class' => 'required|string',
        ];
    }
}
