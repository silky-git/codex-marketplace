<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class ShelveRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules()
    {
        return [
            'warehouse_id' => 'exists:inventory_warehouses,id',
            'zone_id' => 'exists:warehouse_zones,id',
            'rack_id' => 'exists:warehouse_racks,id',
            'width' => 'nullable|numeric',
            'lenght' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'status' => 'in:e,f',
            'bay' => 'required|string|regex:/^[a-zA-Z0-9]*$/i|max:191',
            'level' => 'required|string|max:191',
            'position' => 'nullable|string|max:191',
        ];

    }
}
