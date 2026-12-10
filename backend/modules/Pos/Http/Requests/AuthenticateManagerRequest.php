<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;

class AuthenticateManagerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string'
        ];
    }
}
