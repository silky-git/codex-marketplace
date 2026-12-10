<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimDetailsUpdated extends Event
{
    public $expense_claim_details;

    public $request;

    public function __construct($expense_claim_details, $request)
    {
        $this->expense_claim_details = $expense_claim_details;
        $this->request = $request;
    }
}
