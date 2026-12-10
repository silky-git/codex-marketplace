<?php

namespace Modules\Expenses\Listeners;

use Modules\Employees\Events\WidgetsCreating as Event;
use Modules\Expenses\Widgets\ExpensesAmounts;
use Modules\Expenses\Widgets\ExpensesInsights;

class ProvideEmployeeWidgets
{
    public function handle(Event $event)
    {
        $event->dashboard_items->widgets[] = ExpensesAmounts::class;
        $event->dashboard_items->widgets[] = ExpensesInsights::class;
    }
}
