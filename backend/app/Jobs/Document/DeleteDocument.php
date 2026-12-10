<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use Illuminate\Support\Str;
use App\Observers\Transaction;
use App\Models\Document\Document;
use App\Interfaces\Job\ShouldDelete;
use App\Events\Document\DocumentDeleting;

class DeleteDocument extends Job implements ShouldDelete
{
    public function handle(): bool
    {
        $this->authorize();
        if ($this->model->type == 'credit-note'){
           $this->checkIfRelatedToOtherInvoice();
        }

        event (new DocumentDeleting($this->model));

        \DB::transaction(function () {
            Transaction::mute();

            $this->deleteRelationships($this->model, [
                'items', 'item_taxes', 'histories', 'transactions', 'recurring', 'totals', 'fulfillment'
            ]);

            $this->model->delete();

            Transaction::unmute();
        });

        return true;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        if ($this->model->transactions()->isReconciled()->count()) {
            $type = Str::plural($this->model->type);
            $message = trans('messages.warning.reconciled_doc', ['type' => trans_choice("general.$type", 1)]);

            throw new \Exception($message);
        }

        if($this->model->type == 'sales-order') {
            $has_invoice = Document::where('order_number', $this->model->document_number)->where('type', 'invoice')->first();

            if ($has_invoice && $has_invoice->exists()) {
                $message = trans('messages.warning.deleted', ['name' => trans_choice("general.sales", 1), 'text' => trans_choice("general.documents", 1)]);
                throw new \Exception($message);
            }
        }
    }

    public function checkIfRelatedToOtherInvoice(){
       if ($this->model->details['invoice_id'] != null){
           $message = trans_choice('credit-debit-notes::general.prevent_delete', 1);

           throw new \Exception($message);
       }
    }
}
