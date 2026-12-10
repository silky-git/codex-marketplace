<?php

namespace Modules\Warehouse\Http\Requests\Api;

use App\Abstracts\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Modules\Warehouse\Traits\MobileApiResponse;
use Modules\Warehouse\Enums\FulfillmentPackUom;

class CreateFulfillmentPackRequest extends FormRequest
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
            'height' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'name' => 'required|string',
            'uom' => 'required|in:' . $this->allUOM(),
            'is_fragile' => 'nullable|boolean',
            'is_packed' => 'required|boolean',
            'items' => 'required|array',
            'items.*.packed_quantity' => 'required|integer',
            'items.*.id' => 'required|integer'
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

    /**
     * Returns all uom cases used for request validation
     * @return string
     */
    private function allUOM(): string
    {
        $uoms = collect(FulfillmentPackUom::cases())->map(function ($uom) {
            return $uom->value;
        })->toArray();

        return implode(',', $uoms);
    }
}
