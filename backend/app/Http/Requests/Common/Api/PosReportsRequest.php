<?php

namespace App\Http\Requests\Common\Api;

use Illuminate\Foundation\Http\FormRequest;

class PosReportsRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
               'start_date'             =>    'sometimes|date|date_format:Y-m-d',
               'end_date'               =>    'sometimes|date|date_format:Y-m-d',
        ];
    }
}
