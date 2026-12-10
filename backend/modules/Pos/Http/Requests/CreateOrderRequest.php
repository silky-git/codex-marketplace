<?php

namespace Modules\Pos\Http\Requests;

use Illuminate\Support\Str;
use App\Http\Requests\Document\Document;
use Illuminate\Validation\Factory as ValidationFactory;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends Document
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
        $rules = parent::rules();

        $requestData = $this->all();
        $requestData['discount_type'] = in_array(strtolower($requestData['discount_type']), ['fixed', 'normal']) ? 'normal' : 'percentage';

        $this->replace($requestData);

        $rules = collect($rules)->except([
            'type',
            "document_number",
            "status",
            "currency_code",
            "currency_rate",
            "contact_name",
            "category_id",
            "company_logo",
            "attachment.*",
            "recurring_count",
            "recurring_interval",
            "amount",
            "contact_id",
        ])->toArray();

        $currentCompanyId = company_id();

        $rules['issued_at'] = str_replace('|before_or_equal:due_at', '', $rules['issued_at']);
        $rules['due_at'] = str_replace('|after_or_equal:issued_at', '', $rules['due_at']);
        $rules['payments'] = $this->input('status') == 'inservice' ? 'array' : 'required|array';
        $rules['items.*.item_id'] =  ['required_if:orders.*.instant_order,false|integer',  Rule::exists('items', 'id')->where(function ($query) use ($currentCompanyId) {
            $query->where('company_id', $currentCompanyId);
        }),];
        $rules['items.*.price'] =  'required';
        $rules['items.*.quantity'] =  'required';
        $rules['payments.*.type'] =  'required|in:cash,credit-card,pay-tabs,payment_transfer,|paytabs_enabled';
        $rules['payments.*.amount'] =  'required';
        $rules['payments.*.reference'] =  'nullable';
        $rules['customer_id'] =  'nullable|exists:contacts,id';
        $rules['change'] = 'nullable|regex:/^\d+(\.\d{1,4})?$/';
        // $rules['change'] =  'nullable|amount';
        $rules['discount'] = 'nullable|regex:/^\d+(\.\d{1,4})?$/';
        $rules['discount_type'] =  'required|in:normal,percentage';

        // Instant order validation
        $rules['instant_order'] =  'nullable|boolean';

        $instant_order = $this->input('instant_order');
        if ($instant_order == true) {
            $rules['items'] = 'required|array|min:1|max:1';
            $rules['items.*.item_id'] =  "nullable";
            $rules['items.*.quantity'] =  "nullable";

            $requestData = $this->all();
            $requestData['items'][0]['item_id'] = null;
            $requestData['items'][0]['quantity'] = 1;
            $this->replace($requestData);
        }

        //check discount is integer or decimal by regex allowed 0.00 or 0

        return $rules;
    }
}
