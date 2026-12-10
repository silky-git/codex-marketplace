<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class ApproverSpecifying extends Event
{
    public $employee;

    public $approver_user_id;

    public function __construct($employee, $approver_user_id)
    {
        $this->employee = $employee;
        $this->approver_user_id = $approver_user_id;
    }
}
