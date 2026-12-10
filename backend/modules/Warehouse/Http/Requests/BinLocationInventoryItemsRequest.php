<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class BinLocationInventoryItemsRequest extends FormRequest
{
    private $rules = [
        'inventory_item_id'=> 'required',
        'items' => 'required|array',
        'items.*.binlocation_ids' => 'nullable|array',
        'items.*.item_quantity' => 'required|string',
        'items.*.binlocation_ids.*' => 'required|exists:bin_locations,id',
    ];
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = $this->rules;

        return $rules;
    }
}
