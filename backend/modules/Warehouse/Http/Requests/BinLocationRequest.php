<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class BinLocationRequest extends FormRequest
{
    private $rules = [
        'warehouse_id' => 'required|exists:inventory_warehouses,id',
        'shelve_id' => 'nullable|exists:warehouse_shelves,id',
        'code' => 'nullable|unique:bin_locations,code|regex:/^[a-zA-Z0-9]*$/i',
        'is_active' => 'boolean',
        'length' => 'numeric',
        'width' => 'numeric',
        'height' => 'numeric',
    ];
    /**
     *
     * @return array
     */
    public function rules()
    {
        $rules = $this->rules;

        $codeRules = [
            'nullable',
            'regex:/^[a-zA-Z0-9]*$/i',
        ];

        $uniqueRule = 'unique:bin_locations,code';
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $uniqueRule .= ',' . $this->bin_location->id;
        }

        $codeRules[] = $uniqueRule;
        $rules['code'] = $codeRules;

        return $rules;
    }
}
