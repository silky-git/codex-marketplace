<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimDetailsUpdating extends Event
{
    public $expense_claim;

    public $request;

    public function __construct($expense_claim, $request)
    {
        $this->expense_claim = $expense_claim;
        $this->request = $request;
    }
}
