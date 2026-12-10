<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class CartUpdateProducts extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
             'items'                     => 'required|array',
            // 'items.*.item_id'           => 'required|exists:items,id',
            // 'items.*.item_quantity'     => 'required',
        ];
    }
}
