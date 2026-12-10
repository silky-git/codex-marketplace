<?php

namespace Modules\Expenses\Listeners;

use App\Events\Document\DocumentCreated as Event;
use App\Traits\Jobs;
use Modules\Expenses\Jobs\CreateExpenseClaimDetails;
use Modules\Expenses\Models\ExpenseClaim;

class CreateDocumentDetails
{
    use Jobs;

    public function handle(Event $event)
    {
        if ($event->document->type !== ExpenseClaim::TYPE) {
            return;
        }

        $this->dispatch(new CreateExpenseClaimDetails($event->document, $event->request));
    }
}
