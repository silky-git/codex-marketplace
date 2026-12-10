<?php

namespace Modules\Assets\Listeners;

use Modules\Employees\Events\DetermineRelationships as Event;

class AddEmployeeRelationship
{
    public function handle(Event $event)
    {
        $event->rel->relationships['allotments'] = 'assets::general.allotments';
    }
}
