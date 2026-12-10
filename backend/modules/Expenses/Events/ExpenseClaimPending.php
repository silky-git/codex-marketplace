<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ExpenseClaimPending extends Event
{
    public $document;

    public function __construct($document)
    {
        $this->document = $document;
    }
}
