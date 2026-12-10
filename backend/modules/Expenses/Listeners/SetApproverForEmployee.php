<?php

namespace Modules\Expenses\Listeners;

use App\Traits\Jobs;
use Modules\Expenses\Jobs\SetApproverForEmployee as SetApprover;

class SetApproverForEmployee
{
    use Jobs;

    public function handle($event)
    {
        $this->dispatch(new SetApprover($event->employee, $event->request));
    }
}
