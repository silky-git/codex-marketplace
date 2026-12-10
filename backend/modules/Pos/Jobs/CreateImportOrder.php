<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Models\Common\Contact;
use Illuminate\Support\Carbon;
use App\Models\Document\Document;
use Illuminate\Support\Facades\URL;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Document\CreateDocument;
use Modules\Inventory\Models\Item;
use Modules\Pos\Jobs\NewRegisterSale;
use Modules\Pos\Http\Requests\Api\CreateImportOrderRequest;


class CreateImportOrder extends Job implements ShouldCreate
{
    use Documents;

    protected $requests;

    public function __construct(CreateImportOrderRequest $requests)
    {
        $this->requests = $requests;
    }

    public function handle()
    {
        $createdOrders = [];

        if (!empty($this->requests['orders'])){
            \DB::transaction(function () use (&$createdOrders) {

            foreach ($this->requests['orders'] as $request) {
                $request = new Request($request);
                    $request = $this->prepareRequest($request);

                    if(isset($request['items'])){
                        $request['items'] = array_map(function ($item) {
                            if (empty($item['warehouse_id'])) {
                                $item['warehouse_id'] = optional(Item::where('item_id', $item['item_id'])->where('default_warehouse',1)->first())->warehouse_id;
                            }
                            return $item;
                        }, $request['items']);
                    }

                    /** 
                     * replace the main http request that contains array of orders with the current request
                     *  because Modules\Inventory\Observers\Document\DocumentItem will use this request
                    */
                    request()->replace($request->input());
                    
                    $model = $this->dispatch(new CreateDocument($request));

                    if (isset($request['payments']) && $request['payments'][0]['type'] != "pay-tabs") {
                        $this->dispatch(new CreateOrderTransactions($model, $request));
                        $this->dispatch(new NewRegisterSale($model, $request));
                    }

                    if ($request->has("payments") && $request['payments'][0]['type'] == "pay-tabs" && setting("pay-tabs.enabled") != "1") {
                        $model->setAttribute('pay_link', URL::signedRoute('signed.pay-tabs.get-signed-url', [$model['id']]));
                    }

                    // Append share url
                    $model->setAttribute('share_url', URL::signedRoute('signed.invoices.show', [$model['id']]));
                    $model->setAttribute('order_date', Carbon::parse(json_decode($model['issued_at']))->format('Y/m/d H:i'));

                    // Create Instant Order if instant_order is true
                    if ($request->get("instant_order") == true ){

                        $document = Document::with('items')->where('id', $model['id'])->first();

                        $this->ajaxDispatch(new CreateInstantOrder($document));
                    }

                    $createdOrders[] = $model;
                }
            });
        }else{
            throw new \Exception(trans('pos::messages.no_orders_found'));
        }

        return $createdOrders;
    }

    protected function prepareRequest($request)
    {
        $currency_code = setting('default.currency');
        $contactID = $request['customer_id'] ?? setting('pos.general.guest_customer_id');
        $contact = isset($request->company_id) ? Contact::where('company_id', $request->company_id)->where('id', $contactID)->first() :  Contact::find($contactID);

        $request['currency_code'] = $currency_code;
        $request['currency_rate'] = config('money.' . $currency_code . '.rate');
        $request['document_number'] = $this->getNextDocumentNumber(Order::TYPE);
        $request['contact_id'] = $contact->id;
        $request['contact_name'] = $request->has('contact_name') ? $request->contact_name : $contact->name;
        $request['contact_email'] = $contact->email;
        $request['contact_tax_number'] = $contact->tax_number;
        $request['contact_phone'] = $request->has('contact_phone') ? $request->contact_phone : $contact->phone;
        $request['contact_address'] = $contact->address;
        $request['category_id'] = setting('pos.general.sale_category_id');
        $request['type'] = $request->has('type') ? $request->type : 'pos-order';
        $request['status'] = $request->has('status') ? $request->status : 'processed';
        $request['company_id'] =  $request->has('company_id') ? $request->company_id : company_id();
        $request['sync_at'] = Carbon::now()->format('Y-m-d H:i:s');


        return $request;
    }
}
