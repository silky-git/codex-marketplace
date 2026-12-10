<?php

namespace Modules\Pos\Http\Requests\Api;

use Illuminate\Support\Str;
use App\Http\Requests\Document\Document;
use Illuminate\Validation\Factory as ValidationFactory;
use Illuminate\Validation\Rule;

class CreateImportOrderRequest extends Document
{
    public function __construct(ValidationFactory $validationFactory)
    {

        $validationFactory->extend(
            'paytabs_enabled',
            function ($attribute, $value, $parameters) {
                if (in_array($value, ['pay-tabs'])) {
                    if (setting('pay-tabs.enabled') != '1') {
                        return false;
                    }
                }
                return true;
            },
            __('pay-tabs::general.paytabs_not_enabled')
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $currentCompanyId = company_id();

        $rules['orders'] = 'required|array|min:1';

        $rules['orders.*.issued_at'] = "required|date_format:Y-m-d H:i:s|before_or_equal:orders.*.due_at";
        $rules['orders.*.due_at'] = "required|date_format:Y-m-d H:i:s|after_or_equal:orders.*.issued_at";

        $rules['orders.*.payments'] =  'required|array';
        $rules['orders.*.items'] =  'required|array';
        $rules['orders.*.items.*.item_id'] =  ['required_if:orders.*.instant_order,false|integer',];
        $rules['orders.*.items.*.price'] =  'required|amount';
        $rules['orders.*.items.*.quantity'] =  'required';
        $rules['orders.*.payments.*.type'] =  'required|in:cash,credit-card,pay-tabs,|paytabs_enabled';
        $rules['orders.*.payments.*.amount'] =  'required';
        $rules['orders.*.customer_id'] =  'nullable|exists:contacts,id';
        $rules['orders.*.change'] = 'nullable|regex:/^\d+(\.\d{1,4})?$/';
        // $rules['change'] =  'nullable|amount';
        $rules['orders.*.discount'] = 'nullable|regex:/^\d+(\.\d{1,4})?$/';
        $rules['orders.*.discount_type'] =  'required|in:normal,percentage';

        // Instant order validation
        $rules['orders.*.instant_order'] =  'nullable|boolean';

        $this->validateInstantOrders($rules);

        return $rules;
    }



    /**
     * Validate instant orders.
     *
     * @param array $rules
     * @return void
     */
    protected function validateInstantOrders(&$rules)
    {
        $instantOrders = $this->input('orders.*.instant_order');

        if(isset($instantOrders)){
            foreach ($instantOrders as $key => $instantOrder) {
                if ($instantOrder == true) {
                    $rules['orders.' . $key . '.items'] = 'required|array|min:1|max:1';
                    $rules['orders.' . $key . '.items.*.item_id'] = 'nullable';
                    $rules['orders.' . $key . '.items.*.quantity'] = 'nullable';

                    $requestData = $this->all();
                    $requestData['orders'][$key]['items'][0]['item_id'] = null;
                    $requestData['orders'][$key]['items'][0]['quantity'] = 1;
                    $this->replace($requestData);
                }
            }
        }

    }
}
