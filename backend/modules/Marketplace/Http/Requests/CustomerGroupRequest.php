<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class CustomerGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'          =>         'required',
            'discount_value'=>         'required'
        ];
    }
}
