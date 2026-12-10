<?php

namespace Modules\Expenses\Listeners;

use App\Events\Module\Installed as Event;
use App\Traits\Permissions;
use Artisan;

class FinishInstallation
{
    use Permissions;

    const ALIAS = 'expenses';

    public function handle(Event $event)
    {
        if ($event->alias != self::ALIAS) {
            return;
        }

        $this->callSeeds();

        $this->removeWidgetsPermissionsFromAdmins();
    }

    protected function callSeeds()
    {
        Artisan::call('company:seed', [
            'company' => company_id(),
            '--class' => 'Modules\Expenses\Database\Seeds\ExpensesDatabaseSeeder',
        ]);
    }

    protected function removeWidgetsPermissionsFromAdmins()
    {
        $this->detachPermissionsFromAdminRoles([
            self::ALIAS . '-widgets-expense-claims-approved'               => 'r',
            self::ALIAS . '-widgets-expense-claims-opened'                 => 'r',
            self::ALIAS . '-widgets-expense-claims-paid'                   => 'r',
            self::ALIAS . '-widgets-payments-amount-received-for-claims'   => 'r',
            self::ALIAS . '-widgets-payments-amount-to-be-paid-for-claims' => 'r',
            self::ALIAS . '-widgets-payments-received-for-claims'          => 'r',
            self::ALIAS . '-widgets-total-claims-amount'                   => 'r',
        ]);
    }
}
