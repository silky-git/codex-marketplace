<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use Illuminate\Support\Str;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Models\Document\Document;
use App\Interfaces\Job\ShouldCreate;
use App\Events\Document\DocumentCreated;
use App\Events\Document\DocumentCreating;
use App\Jobs\Document\CreateDocumentTaxes;
use App\Jobs\Common\IndexDataInElasticsearchEngine;
use App\Jobs\Document\CreateDocumentItemsAndTotals;
use App\Models\Auth\User;
use App\Models\Common\Company;
use Modules\SalesPurchaseOrders\Notifications\SendDocumentMail;
use Modules\SalesPurchaseOrders\Notifications\SendDocumentNotification;

class CreateDocument extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Document
    {
        if (empty($this->request['amount'])) {
            $this->request['amount'] = 0;
        }
        event(new DocumentCreating($this->request));

        \DB::transaction(function () {
            $this->model = Document::create($this->request->all());
            if ($this->model->type == "sales-order") {
                $this->emailSalesOrder($this->model);
            }

            if ($this->model->created_from == 'salla::ui') {
                $this->model->timestamps = false;
                $this->model->created_at = $this->request->created_at;
                $this->model->issued_at = $this->request->created_at;
                $this->model->due_at = $this->request->created_at;
                $this->model->save();
            }


            ///create document tax
            if (!empty($this->request['document_total_tax'])) {
                $this->dispatch(new CreateDocumentTaxes($this->model, $this->request));
            }

            // Upload attachment
            if ($this->request->file('attachment')) {
                foreach ($this->request->file('attachment') as $attachment) {
                    $media = $this->getMedia($attachment, Str::plural($this->model->type));

                    $this->model->attachMedia($media, 'attachment');
                }
            }
            if (isset($this->request->options)) {
                $this->dispatch(new CreateDocumentOptions($this->model, $this->request->options));
            }
            $this->dispatch(new CreateDocumentItemsAndTotals($this->model, $this->request));
           
            if($this->model->type == 'pos-order' && $this->model->status != "pending" && $this->model->status != "suspend" && $this->model->status != "inservice"){
                $totalPaid  = collect($this->request['payments'])->sum(function ($payment) {
                    return  $payment['amount'];
                });
                
                if($totalPaid < $this->request['amount']){
                    $this->request['status'] = "partial";
                }
            }
      
            $this->model->update($this->request->all());

            $this->model->createRecurring($this->request->all());
        });

        event(new DocumentCreated($this->model, $this->request));

        // index the document in elasticsearch engine
        if (env('ELASTICSEARCH_Enabled', false)) {
            $content = $this->model->document_number . ' ' . $this->model->order_number . ' ' . $this->model->status . ' ' . $this->model->type . ' ' . $this->model->contact_name . ' ' . $this->model->contact_email  . ' ' . $this->model->contact_phone;
            $params = [
                'index' => $this->model->company_id,
                'body' => [
                    'id' => $this->model->id,
                    'title' => $this->model->document_number,
                    'module' => $this->model->type,
                    'content' => $content,
                ]
            ];
            $this->dispatch(new IndexDataInElasticsearchEngine($params));
        }

        return $this->model;
    }

    /**
     * Download the PDF file of sales order.
     *
     * @param Document $salesOrder
     */
    public function emailSalesOrder(Document $salesOrder)
    {
        if (!empty($salesOrder->contact_email)) {
            // $salesOrder->contact->notify(new SendDocumentMail($salesOrder));
            $company = Company::withoutGlobalScope('App\Scopes\Company')->where('id', $salesOrder->company_id)->first();
            $user = $company->users()->first();
            if ($user) {
                $user->notify(new SendDocumentNotification($salesOrder));
            }
        }
    }
}
