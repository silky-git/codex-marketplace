<?php

namespace App\Abstracts\Http;

use Illuminate\Http\JsonResponse;
use App\Utilities\ResponseBuilder;
use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;

abstract class FormRequest extends BaseFormRequest
{
    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'company_id' => company_id(),
        ]);
    }


    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (request()->is(company_id() . '/api/*')) {
            $response = $this->respondWithDataError(
                422,
                ["data" => $this->request->all(), "errors" => $validator->errors()],
                __('The given data is invalid'),
                402
            );

            throw new \Illuminate\Validation\ValidationException($validator, $response);
        }

        throw (new \Illuminate\Validation\ValidationException($validator))
            ->errorBag($this->errorBag)
            ->redirectTo($this->getRedirectUrl());
    }

    public function respondWithDataError($api_code, $data = [], $msg = null, $http_code = null)
    {
        return ResponseBuilder::asError($api_code)->withData($data)->withMessage($data['message'] ?? $msg)->withHttpCode($http_code)->build();
    }
}
