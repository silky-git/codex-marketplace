<?php

namespace Modules\Zatca\Http\Requests;

use App\Abstracts\Http\FormRequest;

class ZatcaOnboardingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'otp'                       =>     'required',
            'emailAddress'              =>     'required|email',
            'commonName'                =>     'required',
            'organizationName'          =>     'required',
            'organizationalUnitName'    =>     'required',
            'taxNumber'                 =>     'required|digits:15',
            'businessCategory'          =>     'required',
            'registeredAddress'         =>     'required',
            'street_name'               =>     'required',
            'city'                      =>     'required',
            'city_sub_division'         =>     'required',
            'postal_number'             =>     'required|digits:5',
            'plot_identification'       =>     'required|digits:5',
            'building_number'           =>     'required|digits:4',
            'business_type'            =>     'required',
        ];
    }
}
