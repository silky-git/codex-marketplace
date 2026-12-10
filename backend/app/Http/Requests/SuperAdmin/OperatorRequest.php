<?php

namespace App\Http\Requests\SuperAdmin;

use App\Abstracts\Http\FormRequest;


class OperatorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "operator_companies.*" => "required|exists:companies,id",
        ];
    }
}
