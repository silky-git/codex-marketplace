<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimDetailsCreating extends Event
{
    public $request;

    public function __construct($request)
    {
        $this->request = $request;
    }
}
