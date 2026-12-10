<?php

namespace Modules\CreditDebitNotes\Jobs\SalesDebitNotes;

use App\Abstracts\Job;
use App\Models\Document\Document;
use Modules\CreditDebitNotes\Models\SalesDebitNoteDetails;

class CreateDebitNoteDetails extends Job
{
    protected $sales_debit_note;

    protected $request;

    public function __construct(Document $sales_debit_note, $request)
    {
        $this->sales_debit_note = $sales_debit_note;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): ?SalesDebitNoteDetails
    {
        if (!$this->request->has('invoice_id')) {
            return null;
        }

        return SalesDebitNoteDetails::create([
            'company_id' => $this->sales_debit_note->company_id,
            'document_id' => $this->sales_debit_note->id,
            'invoice_id'    => $this->request['invoice_id'],
        ]);
    }
}
