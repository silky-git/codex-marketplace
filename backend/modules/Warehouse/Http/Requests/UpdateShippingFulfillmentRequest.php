<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Modules\Warehouse\Enums\FulfillmentDeliveryTypes;

class UpdateShippingFulfillmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'delivery_type' => 'required|in:' . $this->allDeliveryTypes(),
            'carrier' => 'required_if:delivery_type,' . FulfillmentDeliveryTypes::COURIER->value . '|nullable|string',
            'tracking_number' => 'required_if:delivery_type,' . FulfillmentDeliveryTypes::COURIER->value . '|nullable|string',
        ];
    }

    /**
     * Returns all Delivery Types cases used for request validation
     * @return string
     */
    private function allDeliveryTypes(): string
    {
        $types = collect(FulfillmentDeliveryTypes::cases())->map(function ($type) {
            return $type->value;
        })->toArray();

        return implode(',', $types);
    }
}
