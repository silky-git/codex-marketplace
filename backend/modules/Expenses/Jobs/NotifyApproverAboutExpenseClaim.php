<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use App\Models\Auth\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Modules\Expenses\Models\ExpenseClaim;
use Modules\Expenses\Notifications\PendingExpenseClaimNotice;

class NotifyApproverAboutExpenseClaim extends Job
{
    protected $expense_claim;

    public function __construct(ExpenseClaim $expense_claim)
    {
        $this->expense_claim = $expense_claim;
    }

    public function handle()
    {
        Notification::send($this->getApprovers(), new PendingExpenseClaimNotice($this->expense_claim));
    }

    private function getApprovers(): Collection
    {
        if ($approver = User::where('id', $this->expense_claim->approver_id)->first()) {
            return collect([$approver]);
        }

        return User::wherePermissionIs('update-expenses-approve-expense-claims')->get();
    }
}
