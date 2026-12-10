<?php

namespace Modules\Payroll\Listeners;

use App\Traits\Modules;
use Modules\Employees\Events\HRDropdownCreated as Event;

class AddToAdminMenu
{
    use Modules;

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        if ($this->moduleIsDisabled('payroll')) {
            return;
        }

        $user = user();

        if (!$user->can([
            'read-payroll-payroll',
            'read-payroll-pay-calendars',
            'read-payroll-run-payrolls',
        ])) {
            return;
        }

        if ($user->can('read-payroll-pay-calendars')) {
            $event->menu->route('payroll.pay-calendars.index', trans_choice('payroll::general.pay_calendars', 2), [], 10, []);
        }

        if ($user->can('read-payroll-run-payrolls')) {
            $event->menu->route('payroll.run-payrolls.index', trans_choice('payroll::general.run_payrolls', 2), [], 20, []);
        }
    }
}
