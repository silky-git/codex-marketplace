<?php

namespace App\Http\Requests\SuperAdmin;

use App\Abstracts\Http\FormRequest;

class Plan extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|array',
            'price' => 'required|nullable',
            'features' => 'required|array',
            'features.*' => 'required',
        ];
    }
}
