<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimApproved extends Event
{
    public $document;

    public function __construct($document)
    {
        $this->document = $document;
    }
}
