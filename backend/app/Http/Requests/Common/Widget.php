<?php

namespace App\Http\Requests\Common;

use App\Abstracts\Http\FormRequest;
use Illuminate\Support\Str;

class Widget extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'dashboard_id' => 'required|integer',
            'class' => 'required',
            'sort' => 'integer',
        ];

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] = 'required';
        } else {
            $rules['name'] = 'required|string';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'class.required' => trans('validation.required', ['attribute' => Str::lower(trans_choice('general.types', 1))]),
        ];
    }
}
