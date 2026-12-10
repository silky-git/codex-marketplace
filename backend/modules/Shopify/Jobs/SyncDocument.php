<?php

namespace Modules\Shopify\Jobs;

use App\Abstracts\Job;
use App\Jobs\Document\CreateDocument as BaseCreateDocument;
use App\Jobs\Document\UpdateDocument as BaseUpdateDocument;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Traits\Documents;
use Date;
use Modules\Shopify\Traits\Sync;

class SyncDocument extends Job
{
    use Documents, Sync;

    protected $request;
    protected $currency;
    protected $items;

    /**
     * Create a new job instance.
     *
     * @param  $payment
     * @param  $transaction
     */
    public function __construct($request)
    {
        $this->request = $request;
        $this->selectCurrency($request['currency']);
        $this->selectCustomer();
        $this->addItems($request['line_items']);
    }

    /**
     * Execute the job.
     *
     * @return mixed
     */
    public function handle()
    {
        $integration = Transaction::where('reference', 'order-id:' . $this->request['id'])->first();

        if ($integration) {
            $document = $this->dispatch(new BaseUpdateDocument($integration->invoice, $this->getDocumentData()));

            $document->update(['status' => 'paid']);
            $integration->update(['amount' => $document->amount]);
        } else {
            $document = $this->dispatch(new BaseCreateDocument($this->getDocumentData('store')));

            // Mark paid
            event(new \App\Events\Document\PaymentReceived($document, [
                'type' => 'income',
                'mark_paid' => 'invoice',
                'reference' => 'order-id:' . $this->request['id']
            ]));
        }

        return $document;
    }

    protected function getDocumentData($invoice_type = null)
    {
        $type = Document::INVOICE_TYPE;

        $date = Date::parse($this->request['created_at'])->format('Y-m-d H:i:s') ?? Date::today()->toDateString();

        $data = [
            'company_id'        => company_id(),
            'issued_at'         => $date,
            'due_at'            => $date,
            'type'              => $type,
            'order_number'      => $this->request['order_number'],
            'currency_code'     => $this->currency->code,
            'currency_rate'     => $this->currency->rate,
            'items'             => $this->items,
            'notes'             => $this->request['note'],
            'category_id'       => setting('shopify.invoice_category_id'),
            'contact_id'        => $this->customer->id,
            'contact_name'      => $this->customer->name,
            'contact_email'     => $this->customer->email,
            'contact_phone'     => $this->customer->phone,
            'contact_address'   => $this->customer->address,
            'contact_country'   => $this->customer->country,
            'contact_state'     => $this->customer->state,
            'contact_zip_code'  => $this->customer->zip,
            'contact_city'      => $this->customer->city,
            'description'       => $this->request['note'],
            'totals'            => $this->getShipping($this->request['shipping_lines']),
            'created_from'      => source_name('shopify'),
        ];

        foreach ($this->request['discount_codes'] as $total_discount) {
            $amount = $total_discount['amount'];

            switch ($total_discount['type']) {
                case 'percentage':
                    $discount_type = 'percentage';
                    break;

                case 'shipping':
                    $amount = '0';
                    $discount_type = '';
                    break;

                default:
                    $discount_type = '';
                    break;
            }

            $data += [
                'discount'          => $amount,
                'discount_type'     => $discount_type,
            ];
        }

        if ($invoice_type === 'store') {
            $data += [
                'status'          => 'draft',
                'document_number' => $this->getNextDocumentNumber($type)
            ];
        }

        return $data;
    }
}
