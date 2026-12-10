<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimRefusing extends Event
{
    public $expense_claim;

    public $reason;

    public function __construct($expense_claim, $reason)
    {
        $this->expense_claim = $expense_claim;
        $this->reason = $reason;
    }
}
