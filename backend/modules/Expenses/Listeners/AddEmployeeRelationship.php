<?php

namespace Modules\Expenses\Listeners;

use Modules\Employees\Events\DetermineRelationships as Event;

class AddEmployeeRelationship
{
    public function handle(Event $event)
    {
        $event->rel->relationships['expense_claim_details'] = 'expenses::general.expense_claims';
    }
}
