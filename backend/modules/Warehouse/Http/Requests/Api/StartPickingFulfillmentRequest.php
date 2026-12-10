<?php

namespace Modules\Warehouse\Http\Requests\Api;

use App\Abstracts\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Warehouse\Http\Requests\UpdatePickingFulfillmentRequest;
use Modules\Warehouse\Traits\MobileApiResponse;

class StartPickingFulfillmentRequest extends FormRequest
{
    use MobileApiResponse;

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
        return  [
            'id' => 'required|exists:document_fulfillment_items,id',
            'quantity' => 'required|integer',
            'picked_quantity' => 'required|integer',
            'issue' => 'nullable|boolean',
            'issue_note' => 'nullable|string',
        ];
    }

    /**
     * Custom Response Format when validator fails
     *
     * @param Validator $validator
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json(
                $this->buildJsonResponse(
                    $state = false,
                    $message = __('The given data is invalid'),
                    $code = 422,
                    $data = null,
                    $error = $validator->errors()->first(),
                ),
                422
            )
        );
    }
}
