<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Modules\Warehouse\Enums\FulfillmentPackUom;

class UpdatePackingFulfillmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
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
            'items.*.items.*.packed_quantity' => 'required|integer',
        ];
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
