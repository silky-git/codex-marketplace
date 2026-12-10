<?php

namespace Modules\Pos\Http\Requests\Api;

use Illuminate\Support\Str;
use App\Http\Requests\Document\Document;
use Illuminate\Validation\Rule;

class CreateImportSuspendOrderRequest extends Document
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $currentCompanyId = company_id();

        $rules['orders'] = 'required|array|min:1';
        $rules['orders.*.items'] =  'required|array';
        $rules['orders.*.items.*.item_id'] =  ['required_if:orders.*.instant_order,false|integer',  Rule::exists('items', 'id')->where(function ($query) use ($currentCompanyId) {
            $query->where('company_id', $currentCompanyId);
        }),];
        $rules['orders.*.items.*.price'] =  'required|amount';
        $rules['orders.*.items.*.quantity'] =  'required';
        $rules['orders.*.customer_id'] =  'nullable|exists:contacts,id';
        $rules['orders.*.change'] = 'nullable|regex:/^\d+(\.\d{1,4})?$/';
        $rules['orders.*.items.*.tax_ids.*'] = 'exists:item_taxes,id';

        return $rules;
    }
}
