<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class ZoneRequest extends FormRequest
{

    private $rules = [
        'warehouse_id' => 'exists:inventory_warehouses,id',
        'code' => "required|max:191|unique:warehouse_zones,code",
        'name' => 'nullable|max:191',
        'description' => 'nullable|max:1024',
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
            $rules['code'] .= ',' . $this->route('zone');
        }

        return $rules;

    }
}
