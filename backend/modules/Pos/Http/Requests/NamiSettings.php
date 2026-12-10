<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;

class NamiSettings extends FormRequest
{
    public function rules(): array
    {
        return [
            "enable_nami" => "nullable",
            "terminal_ip_address" => "bail|nullable|required_if:enable_nami,1|string",
            "terminal_port" => "bail|nullable|required_if:enable_nami,1|numeric",
            "cash_register_no" => "bail|nullable|required_if:enable_nami,1|numeric|min:8",
            "ecr_reference_no" => "bail|nullable|required_if:enable_nami,1|numeric|min:14",
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            "terminal_ip_address.required_if" => trans('validation.required', ['attribute' => 'client id']),
            "terminal_port.required_if" => trans('validation.required', ['attribute' => 'port code']),
            "cash_register_no.required_if" => trans('validation.required', ['attribute' => 'declaration number']),
            "ecr_reference_no.required_if" => trans('validation.required', ['attribute' => 'declaration date']),
        ];
    }
}
