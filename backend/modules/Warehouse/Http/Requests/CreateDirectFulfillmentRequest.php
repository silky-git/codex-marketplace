<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Modules\Warehouse\Enums\FulfillmentDeliveryTypes;
use Modules\Warehouse\Enums\FulfillmentPackUom;

class CreateDirectFulfillmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'warehouse' => 'required|exists:inventory_warehouses,id',
            'name' => 'required|string',
            'delivery_type' => 'required|in:' . $this->allDeliveryTypes(),
            'carrier' => 'required_if:delivery_type,' . FulfillmentDeliveryTypes::COURIER->value . '|nullable|string',
            'tracking_number' => 'required_if:delivery_type,' . FulfillmentDeliveryTypes::COURIER->value . '|nullable|string',
            'items' => 'required|array',
            'items.*.height' => 'nullable|numeric',
            'items.*.width' => 'nullable|numeric',
            'items.*.length' => 'nullable|numeric',
            'items.*.weight' => 'nullable|numeric',
            'items.*.name' => 'required|string',
            'items.*.uom' => 'required|in:' . $this->allUOM(),
            'items.*.is_fragile' => 'nullable|boolean',
            'items.*.is_packed' => 'required|boolean',
            'items.*.items' => 'required|array',
            'items.*.items.*.id' => 'required|integer',
            'items.*.items.*.picked_quantity' => 'required|integer',
            'items.*.items.*.packed_quantity' => 'required|integer',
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
