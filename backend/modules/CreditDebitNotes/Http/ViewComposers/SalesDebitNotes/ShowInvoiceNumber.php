<?php

namespace Modules\CreditDebitNotes\Http\ViewComposers\SalesDebitNotes;

use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Http\Requests\Document\Document;
use App\Models\Document\Document as DocumentModel;

class ShowInvoiceNumber
{
    public function compose(View $view)
    {
        $credit_note = $view->getData()['sales_debit_note'];


        if (!optional($credit_note->details)->invoice_id) {
            return;
        }

        $invoice =  DocumentModel::withoutGlobalScopes()->findOrFail($credit_note->details->invoice_id);

        $credit_note->invoice_id = $invoice->document_number;

        // dd($credit_note->invoice_id,$invoice,$invoice->document_number);

        $view->getFactory()->startPush(
            'issued_at_input_end',
            view('credit-debit-notes::partials.sales_debit_notes.invoice_number', compact('credit_note'))
        );
    }
   
}
