<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use Modules\Expenses\Events\ExpenseClaimRefused;
use Modules\Expenses\Events\ExpenseClaimRefusing;
use Modules\Expenses\Models\ExpenseClaim;

class RefuseExpenseClaim extends Job
{
    protected $expense_claim;

    protected $reason;

    public function __construct(ExpenseClaim $expense_claim, $reason)
    {
        $this->expense_claim = $expense_claim;
        $this->reason = $reason;
    }

    public function handle(): ExpenseClaim
    {
        event(new ExpenseClaimRefusing($this->expense_claim, $this->reason));

        $this->expense_claim->details()->update(['reason' => $this->reason]);

        $this->expense_claim->update(['status' => 'refused']);

        event(new ExpenseClaimRefused($this->expense_claim, $this->reason));

        return $this->expense_claim;
    }
}
