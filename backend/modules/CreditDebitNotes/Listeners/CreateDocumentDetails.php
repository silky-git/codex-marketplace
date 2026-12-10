<?php

namespace Modules\CreditDebitNotes\Listeners;

use App\Traits\Jobs;
use Modules\CreditDebitNotes\Models\DebitNote;
use Modules\CreditDebitNotes\Models\CreditNote;
use App\Events\Document\DocumentCreated as Event;
use Modules\CreditDebitNotes\Models\SalesDebitNote;
use Modules\CreditDebitNotes\Jobs\DebitNote\CreateDebitNoteDetails;
use Modules\CreditDebitNotes\Jobs\CreditNote\CreateCreditNoteDetails;
use Modules\CreditDebitNotes\Jobs\SalesDebitNotes\CreateDebitNoteDetails as CreateSalesDebitNoteDetails;

class CreateDocumentDetails
{
    use Jobs;

    public function handle(Event $event)
    {
        if (!in_array($event->document->type, [CreditNote::TYPE, DebitNote::TYPE,SalesDebitNote::TYPE], true)) {
            return;
        }



        $jobs = [
            CreditNote::TYPE => CreateCreditNoteDetails::class,
            DebitNote::TYPE  => CreateDebitNoteDetails::class,
            SalesDebitNote::TYPE => CreateSalesDebitNoteDetails::class,
        ];


        $this->dispatch(new $jobs[$event->document->type]($event->document, $event->request));
    }
}
