<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class RackRequest extends FormRequest
{

    private $rules = [
        'warehouse_id' => 'required|exists:inventory_warehouses,id',
        'zone_id' => 'required|exists:warehouse_zones,id',
        'code' => "required|max:191|unique:warehouse_zones,code",
        'width' => 'nullable|numeric',
        'lenght' => 'nullable|numeric',
        'height' => 'nullable|numeric',
        'status' => 'in:e,f',
    ];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules()
    {
        $rules = $this->rules;

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['code'] .= ',' . $this->route('rack');
        }

        return $rules;

    }
}
