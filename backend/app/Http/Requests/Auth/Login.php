<?php

namespace App\Http\Requests\Auth;

use App\Utilities\ResponseBuilder;
use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest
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
            // 'email' => 'required|email',
            'password' => 'required',
        ];
    }


    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (request()->is('api/*')) {
            $response = $this->respondWithDataError(
                422,
                ["data" => $this->request->all(),"errors" => $validator->errors()]
                ,__('The given data is invalid')
            );

            throw new \Illuminate\Validation\ValidationException($validator, $response);
        }
    }

    public function respondWithDataError($api_code, $data = [], $msg = null, $http_code = null)
    {
        return ResponseBuilder::asError($api_code)->withData($data)->withMessage($data['message'] ?? $msg)->withHttpCode($http_code)->build();
    }


}
