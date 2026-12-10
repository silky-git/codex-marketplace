<?php

namespace Modules\Expenses\Listeners;

use Modules\Expenses\Events\ExpenseClaimApproved;
use App\Jobs\Document\CreateDocumentHistory;
use App\Traits\Jobs;

class MarkExpenseClaimApproved
{
    use Jobs;

    public function handle(ExpenseClaimApproved $event)
    {
        if ($event->document->status != 'partial') {
            $event->document->status = 'approved';

            $event->document->save();
        }

        $this->dispatch(
            new CreateDocumentHistory(
                $event->document,
                0,
                trans('expenses::expense_claims.messages.marked_approved', ['type' => trans_choice('expenses::general.expense_claims', 1)])
            )
        );
    }
}
