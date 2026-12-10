<?php

namespace Modules\Expenses\Listeners;

use Modules\Employees\Events\AddingHRDropdown;

class ShowHRDropdown
{
    public function handle(AddingHRDropdown $event)
    {
        if (user()->can([
            'read-expenses-expenses',
            'read-expenses-expense-claims',
        ])) {
            $event->show_dropdown = true;

            return false;
        }
    }
}
