<?php

namespace Modules\Expenses\Listeners;

use Illuminate\Support\Facades\Auth;
use Modules\Employees\Events\HRDropdownCreated as Event;

class AddToAdminMenu
{
    /**
     * Handle the event.
     *
     * @param Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        $user = Auth::user();

        if (!$user->can([
            'read-expenses-expenses',
            'read-expenses-expense-claims',
        ])) {
            return;
        }

        if ($user->can('read-expenses-expense-claims')) {
            $event->menu->route('expenses.expense-claims.index', trans_choice('expenses::general.expense_claims', 2), [], 40, []);
        }
    }
}
