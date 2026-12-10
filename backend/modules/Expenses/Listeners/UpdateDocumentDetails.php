<?php

namespace Modules\Expenses\Listeners;

use App\Events\Document\DocumentUpdated as Event;
use App\Traits\Jobs;
use Modules\Expenses\Jobs\UpdateExpenseClaimDetails;
use Modules\Expenses\Models\ExpenseClaim;

class UpdateDocumentDetails
{
    use Jobs;

    public function handle(Event $event)
    {
        if ($event->document->type !== ExpenseClaim::TYPE) {
            return;
        }

        $this->dispatch(new UpdateExpenseClaimDetails($event->document, $event->request));
    }
}
