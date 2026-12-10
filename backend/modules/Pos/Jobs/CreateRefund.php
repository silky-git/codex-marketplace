<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Models\Common\Contact;
use Illuminate\Support\Carbon;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\Auth;
use App\Jobs\Document\CreateDocument;
use App\Models\Document\Document as Document;
use Modules\CreditDebitNotes\Models\CreditNote;
use Modules\CreditDebitNotes\Jobs\Refund\CreateRefundTransaction;
use Spatie\Activitylog\Models\Activity;

class CreateRefund extends Job implements ShouldCreate
{
    use Documents;

    public function handle()
    {

        $this->prepareRequest();
        \DB::transaction(function () {
            $this->model = $this->dispatch(new CreateDocument($this->request));

            $this->request["type"]              = "expense";
            $this->request["payment_method"]    = "offline-payments.cash.1";
            $this->request["number"]            = $this->getNextTransactionNumber();
            $this->request["paid_at"]           = Carbon::now()->format('Y-m-d H:i:s');

            $CreditNote = CreditNote::find($this->model->id);
            $this->dispatch(new CreateRefundTransaction($CreditNote, $this->request));


            if (isset($this->request['order_number'])) {
                $originalOrder = Document::where('document_number', $this->request['order_number'])->first();
                if (isset($originalOrder)) {
                    activity('document credit note created')
                        ->performedOn($originalOrder)
                        ->causedBy(auth()->user())
                        ->withProperties([
                            'credit_note_id' => $this->model->id,
                            'credit_note_number' => $this->model->document_number
                        ])
                        ->tap(function (Activity $activity) {
                            $descriptions = [
                                'en-GB' => "Credit note {$this->model->document_number} has been created for order number {$this->request['order_number']}",
                                'ar-SA' => "تم إنشاء مرتجع رقم {$this->model->document_number} للطلب رقم {$this->request['order_number']}",
                            ];
                            $activity->description = json_encode($descriptions);
                            $activity->event = "documentCreditNoteCreated";
                        })
                        ->log("Credit note {$this->model->document_number} has been created");
                }
            }
        });


        return $this->model;
    }

    /**
     * Helper function to get invoice details.
     *
     * @param String $invoiceNumber
     * @return Response
     */
    public function invoice($orderNumber)
    {
        $order = Document::with('contact', 'transactions', 'totals')->where("document_number", $orderNumber)
            ->whereIn("type", ["pos-order"])->firstOrFail();
        return $order;
    }

    public function discounts_amount($items)
    {
        $discount = 0;
        foreach ($items as $item) {
            $discount += $item["discount_amount"] * $item["quantity"];
        }
        return $discount;
    }


    protected function prepareRequest()
    {
        $oldorder = Order::where("document_number", $this->request->order_number)->firstOrFail();
        $currency_code = setting('default.currency');
        $contact = Order::where("document_number", $this->request->order_number)->firstOrFail()->contact;

        $this->request['currency_code'] = $currency_code;
        $this->request['currency_rate'] = config('money.' . $currency_code . '.rate');
        $this->request['document_number'] = $this->getNextDocumentNumber(CreditNote::TYPE);
        $this->request['contact_id'] = $contact->id;
        $this->request['contact_name'] = $contact->name;
        $this->request['contact_email'] = $contact->email;
        $this->request['contact_tax_number'] = $contact->tax_number;
        $this->request['contact_phone'] = $contact->phone;
        $this->request['contact_address'] = $contact->address;

        $this->request['created_from'] = "POS::API";
        $this->request['created_by'] = Auth::user()->id;
        $this->request['category_id'] = setting('pos.general.sale_category_id');
        $this->request['type'] = 'credit-note';
        $this->request['status']  = 'draft';
        $this->request['mada_callback'] = $oldorder->transactions()->paytype('offline-payments.bank_card.pos')->value('mada_callback') ?? NULL;
        $this->request['issued_at'] = Carbon::now()->format('Y-m-d H:i:s');
        $this->request['due_at'] = Carbon::now()->format('Y-m-d H:i:s');
        $this->request['paid_at'] = Carbon::now()->format('Y-m-d H:i:s');

        $this->request["invoice_id"] = $oldorder->id;
        $this->request['credit_customer_account'] = 0;
    }
}
