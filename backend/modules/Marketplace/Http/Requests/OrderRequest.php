<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\PaymentMethod;
use App\Models\Setting\Setting;
use App\Traits\Documents;
use App\Utilities\Date;
use Carbon\Carbon;
use Modules\Estimates\Observers\Company;
use Modules\Marketplace\Helpers\Cart;
use Modules\Marketplace\Http\Traits\OrderTrait;
use Illuminate\Validation\Rule;
use function PHPUnit\Framework\isEmpty;

class OrderRequest extends FormRequest
{
    use Documents;
    use OrderTrait;
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function prepareForValidation()
    {
        if ($this->address_id == null) {
            $this->rules();
        }


        $company_address = company()->addresses()->where('id', $this->address_id)->first();
        $user = user();
        $documentCategory = \company()->categories()->expense()->first();
        foreach ($this->getVendorsIds() as $one) {
            $items = $this->getItems($one, $company_address['id']);
            $contact = $this->createVendorContact($one);
            $this->merge([
                $one => [ //prepare request
                "document_number"            =>               $this->getNextDocumentNumber('purchase-order'),
                "due_at"                     =>               Carbon::now(),
                "order_number"               =>               null,
                "discount_amount"            =>               "__",
                    "pre_discount"               =>               null,
                    "discount"                   =>               null,
                    "currency_rate"              =>               "1",
                    "type"                       =>               "purchase-order",
                    "status"                     =>               "billed",
                    "amount"                     =>                0,
                    'items'                      =>                $items->toArray(),
                    "notes"                      =>                null,
                    "footer"                     =>                null,
                    "currency_code"              =>                "SAR",
                    "issued_at"                  =>               Carbon::now(),
                    "expected_shipment_date"     =>                Carbon::now(),
                    "discount_type"              =>                "percentage",
                    "contact_id"                 =>                $contact->id,
                    "contact_name"               =>                $contact->name,
                    "contact_email"              =>                $contact->email ?? '',
                    "contact_tax_number"         =>                 null,
                    "contact_phone"              =>                 $contact->phone ?? null,
                    "contact_address"            =>                 $contact->address ?? null,
                    "contact_country"            =>                 $company_address->country_name ?? null,
                    "contact_state"              =>                 $company_address->state ?? null,
                    "contact_zip_code"           =>                 $company_address->zip_code ?? null,
                    "contact_city"               =>                 $company_address->city_name ?? null,
                    "company_id"                 =>                 company_id(),
                    "payment_method"             =>                 $this->payment_method,
                    "address_id"                 =>                 $this->address_id,
                    "category_id"                =>                 $documentCategory->id,
                ]
            ]);
        }
    }



    public function getVendorsIds()
    { //get all items vendor id with distinct
        $vendorIDs = [];
        $items = user()->cart->map(function ($product) {
            return [
                'item_id'           => $product->item_id,
            ];
        });
        foreach ($items as $single) {
            $item = Item::withoutGlobalScope('App\Scopes\Company')->find($single['item_id']);
            if (!in_array($item->company_id, $vendorIDs, true)) {
                array_push($vendorIDs, $item->company_id);
            }
        }
        return $vendorIDs;
    } //end getVendorsIds

    public function createVendorContact($one)
    {
        $vendor_company = \App\Models\Common\Company::withoutGlobalScope('App\Scopes\user')->find($one);
        $contact = Contact::updateOrCreate([
            'type'          => 'vendor',
            'name'          => $vendor_company->name,
            'email'         => $vendor_company->email,
            'currency_code' => 'SAR',
            'company_id'    => company_id(),
            'enabled'       =>  1,
        ]);
        return $contact;
    }

    public function rules()
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => ['required', Rule::exists('payment_methods', 'code')
                ->where(fn($q) => $q->where('enabled', 1))],
        ];
    }
}
