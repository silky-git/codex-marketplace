<?php

namespace Modules\Expenses\Listeners;

use Modules\Expenses\Events\ExpenseClaimPending;
use App\Jobs\Document\CreateDocumentHistory;
use App\Traits\Jobs;
use Modules\Expenses\Jobs\NotifyApproverAboutExpenseClaim;

class MarkExpenseClaimPending
{
    use Jobs;

    public function handle(ExpenseClaimPending $event)
    {
        if ($event->document->status != 'partial') {
            $event->document->status = 'pending';

            $event->document->save();
        }

        $this->dispatch(
            new CreateDocumentHistory(
                $event->document,
                0,
                trans('expenses::expense_claims.messages.marked_pending', ['type' => trans_choice('expenses::general.expense_claims', 1)])
            )
        );

        $this->dispatch(new NotifyApproverAboutExpenseClaim($event->document));
    }
}
