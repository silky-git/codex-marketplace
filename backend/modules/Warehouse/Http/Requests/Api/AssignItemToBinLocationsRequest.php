<?php

namespace Modules\Warehouse\Http\Requests\Api;

use App\Abstracts\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Warehouse\Traits\MobileApiResponse;

class AssignItemToBinLocationsRequest extends FormRequest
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
        return [
            'item_barcode' => 'required|string|exists:inventory_items,barcode',
            'bin_location_barcode' => 'required|string|exists:bin_locations,code',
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
