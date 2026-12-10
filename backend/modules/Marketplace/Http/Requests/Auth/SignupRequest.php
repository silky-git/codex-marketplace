<?php

namespace Modules\Marketplace\Http\Requests\Auth;

use App\Abstracts\Http\FormRequest;
use App\Rules\StrongPassword;

class SignupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'locale'                    =>    'required|string',
            'phone'                     =>    'required|min:9|max:9',
            'phone_code'                =>    'required|string',
            'email'                     =>    'required|email|unique:users,email',
            'password'                  =>    ['required', new StrongPassword],
            'password_confirmation'     =>    'required|min:6|same:password',
        ];
    }
}
