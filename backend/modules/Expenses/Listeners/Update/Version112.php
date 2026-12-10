<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Traits\Jobs;
use App\Traits\Permissions;
use Modules\Expenses\Models\ExpenseClaimDetails;

class Version112 extends Listener
{
    use Jobs, Permissions;

    const ALIAS = 'expenses';

    const VERSION = '1.1.2';

    public function handle(UpdateFinished $event): void
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        $this->removeOrphanedExpenseClaimDetails();
    }

    protected function removeOrphanedExpenseClaimDetails()
    {
        $orphaned_details = ExpenseClaimDetails::doesntHave('expense_claim')->cursor();

        foreach ($orphaned_details as $orphaned_detail) {
            $orphaned_detail->delete();
        }
    }
}
