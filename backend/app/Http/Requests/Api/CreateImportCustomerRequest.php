<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\Contact;
use Carbon\Carbon;

class CreateImportCustomerRequest extends Contact
{

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $company_id = (int) user()->companies()->first()->id;

        $data = $this->all();
        $data = array_map(function ($item) use ($company_id) {
            $item['company_id'] = $company_id;
            $item['type'] = 'customer';
            $item['sync_at'] = Carbon::now()->format('Y-m-d H:i:s');
            return $item;
        }, $data);

        $this->replace($data);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $type = $this->request->get('type', 'customer');

        if (empty(config('type.contact.' . $type))) {
            $type = null;
        }

        $rules['*.name'] = 'required';
        $rules['*.email'] = 'required|email|unique:contacts,email,NULL,id,company_id,' . company_id() . ',type,customer,deleted_at,NULL';
        $rules['*.user_id'] = 'integer|nullable';
        $rules['*.currency_code'] = 'required|string|currency';
        $rules['*.enabled'] = 'boolean';
        $rules['*.company_id'] = 'required';

        return $rules;
    }
}
