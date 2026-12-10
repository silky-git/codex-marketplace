<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class AddressRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'phone'=>'nullable',
            'address'=>'nullable|string|max:1055',
            'city_name'=>'nullable|string|max:1055',
            'country_name'=>'required|string|max:20',
            'zip_code'=>'nullable|string|max:20',
            'state'=>'nullable|string|max:20',
        ];
    }
}
