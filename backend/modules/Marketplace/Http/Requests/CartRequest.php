<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class CartRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_id'           => 'required|exists:items,id',
            'item_quantity'     => 'required|numeric',
            'address_id'        => 'sometimes|exists:addresses,id',
        ];
    }
}
