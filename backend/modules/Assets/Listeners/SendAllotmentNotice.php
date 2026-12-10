<?php

namespace Modules\Assets\Listeners;

use Modules\Assets\Events\AllotmentCreated as Event;
use Modules\Assets\Notifications\AllotmentNotice;

class SendAllotmentNotice
{
    public function handle(Event $event)
    {
        $employee = $event->allotment->employee;

        if (!$contact = $employee->contact) {
            return;
        }

        $contact->notify(new AllotmentNotice($event->allotment));
    }
}
