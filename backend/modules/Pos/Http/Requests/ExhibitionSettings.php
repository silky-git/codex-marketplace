<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;

class ExhibitionSettings extends FormRequest
{
    public function rules(): array
    {
        return [
            "enable_exhibition_integration" => "nullable",
            "exhibition_client_secret" => "bail|nullable|required_if:enable_exhibition_integration,true|string",
            "exhibition_client_id" => "bail|nullable|required_if:enable_exhibition_integration,true|string",
            "exhibition_port_code" => "bail|nullable|required_if:enable_exhibition_integration,true|numeric",
            "exhibition_declaration_number" => "bail|nullable|required_if:enable_exhibition_integration,true|numeric",
            "exhibition_declaration_date" => "bail|required_if:enable_exhibition_integration,true||date_format:Y-m-d",
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            "exhibition_client_secret.required_if" => trans('validation.required', ['attribute' => 'client secret']),
            "exhibition_client_id.required_if" => trans('validation.required', ['attribute' => 'client id']),
            "exhibition_port_code.required_if" => trans('validation.required', ['attribute' => 'port code']),
            "exhibition_declaration_number.required_if" => trans('validation.required', ['attribute' => 'declaration number']),
            "exhibition_declaration_date.required_if" => trans('validation.required', ['attribute' => 'declaration date']),
        ];
    }
}
