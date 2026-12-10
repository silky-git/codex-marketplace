<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use Modules\Pos\Models\Order;
use App\Models\Common\Contact;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Item;
use Illuminate\Support\Facades\Log;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\UpdateDocument;

class UpdatePendingOrder extends Job implements ShouldCreate
{
    use Documents;

    public function handle()
    {
        $this->prepareRequest();

        DB::transaction(function () {
            $document = Order::find($this->request->pending_order_id);
            Log::error("message",[ $document]);
            $this->model = $this->dispatch(new UpdateDocument($document, $this->request));
        });

        return $this->model;
    }

    protected function prepareRequest()
    {
        $currency_code = setting('default.currency');
        $contactID = $this->request['customer_id'] ?? setting('pos.general.guest_customer_id');
        $contact = isset($this->request->company_id) ? Contact::where('company_id', $this->request->company_id)->where('id', $contactID)->first() :  Contact::find($contactID);

        $this->request['currency_code'] = $currency_code;
        $this->request['document'] = $this->request->pending_order_id;
        $this->request['currency_rate'] = config('money.' . $currency_code . '.rate');
        $this->request['document_number'] = $this->request->has('document_number') ? $this->request->document_number : $this->getNextDocumentNumber(Order::TYPE);
        $this->request['contact_id'] = $contact->id;
        $this->request['contact_name'] = $this->request->has('contact_name') ? $this->request->contact_name : $contact->name;
        $this->request['contact_email'] = $contact->email;
        $this->request['contact_tax_number'] = $contact->tax_number;
        $this->request['contact_phone'] = $this->request->has('contact_phone') ? $this->request->contact_phone : $contact->phone;
        $this->request['contact_address'] = $contact->address;
        $this->request['category_id'] = setting('pos.general.sale_category_id');
        $this->request['type'] = $this->request->has('type') ? $this->request->type : 'pos-order';
        $this->request['status'] = $this->request->has('status') ? $this->request->status : 'processed';
        $this->request['company_id'] =  $this->request->has('company_id') ? $this->request->company_id : company_id();

        if (isset($this->request->items)) {

            $this->request['items'] = array_map(function ($item) {
                if (empty($item['warehouse_id'])) {
                    $item['warehouse_id'] = optional(Item::where('item_id', $item['item_id'])->where('default_warehouse', 1)->first())->warehouse_id;
                }
                return $item;
            }, $this->request->items);
        }

        $this->request['sync_at'] =  $this->request->has('sync_at') ? $this->request->sync_at : null;

        return $this->request;
    }
}
