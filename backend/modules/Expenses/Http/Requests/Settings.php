<?php

namespace Modules\Expenses\Http\Requests;

use App\Abstracts\Http\FormRequest;

class Settings extends FormRequest
{
    public function rules(): array
    {
        return [
            'number_prefix' => 'required|string',
            'number_digit'  => 'required|numeric',
            'number_next'   => 'required|numeric',
        ];
    }

    public function authorize()
    {
        return true;
    }
}
