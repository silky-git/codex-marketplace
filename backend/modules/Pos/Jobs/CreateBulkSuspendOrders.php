<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Document\CreateDocument;
use App\Models\Common\Contact;
use App\Traits\Documents;
use Carbon\Carbon;
use Modules\Inventory\Models\Item;
use Modules\Pos\Models\Order;

class CreateBulkSuspendOrders extends Job implements ShouldCreate
{
    use Documents;

    public function handle()
    {
        $orders=$this->prepareRequest();
        foreach ($orders as $order){
            $this->createOrder($order);
        }
    }

    protected function prepareRequest()
    {
        $currency_code = setting('default.currency');
        $contactID = $this->request['customer_id'] ?? setting('pos.general.guest_customer_id');
        $contact = isset($this->request->company_id) ? Contact::where('company_id', $this->request->company_id)->where('id', $contactID)->first() :  Contact::find($contactID);
        $orders=[];
        foreach ($this->request->orders as $key=>$order){
            $order['currency_code'] = $currency_code;
            $order['currency_rate'] = config('money.' . $currency_code . '.rate');
            $order['document_number'] = $this->getNextDocumentNumber(Order::TYPE);
            $order['contact_id'] = $contact->id;
            $order['contact_name'] = $this->request->has('contact_name') ? $this->request->contact_name : $contact->name;
            $order['contact_email'] = $contact->email;
            $order['contact_tax_number'] = $contact->tax_number;
            $order['contact_phone'] = $this->request->has('contact_phone') ? $this->request->contact_phone : $contact->phone;
            $order['contact_address'] = $contact->address;
            $order['category_id'] = setting('pos.general.sale_category_id');
            $order['company_id'] = company_id();
            $order['due_at'] = Carbon::now()->format('Y-m-d H:i:s');
            $order['issued_at'] = Carbon::now()->format('Y-m-d H:i:s');
            $order['type'] = 'pos-order';
            $order['status'] = 'suspend';
            array_push($orders,$order);
        }
        return $orders;
    }

    public function createOrder($order){
        \DB::transaction(function () use ($order) {
            if(isset($order->items)){

                $order->items = array_map(function ($item) {
                    if (empty($item['warehouse_id'])) {
                        $item['warehouse_id'] = optional(Item::where('item_id', $item['item_id'])->where('default_warehouse',1)->first())->default_warehouse;
                    }
                    return $item;
                }, $order->items);
            }
            $this->model = $this->dispatch(new CreateDocument($order));
        });

        return $this->model;
    }
}
