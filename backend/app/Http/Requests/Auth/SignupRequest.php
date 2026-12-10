<?php

namespace App\Http\Requests\Auth;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name'                =>    'required|string',
            'last_name'                 =>    'required|string',
            'locale'                    =>    'required|string',
            'phone'                     =>    'required|min:9|max:9',
            'phone_code'                =>    'required|string',
            'email'                     =>    'required|email|unique:users,email',
            'password'                  =>    ['required', new StrongPassword],
            'password_confirmation'     =>    'required|min:6|same:password',
            'username' => [
                'required',
                'string',
                'unique:users,username',
                'regex:/^[a-zA-Z0-9]+$/',
                'min:6',
                'max:28',
            ],
        ];
    }
}
