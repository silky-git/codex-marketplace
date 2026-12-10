<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Traits\Jobs;
use App\Traits\Permissions;

class Version130 extends Listener
{
    use Jobs, Permissions;

    const ALIAS = 'expenses';

    const VERSION = '1.3.0';

    public function handle(UpdateFinished $event): void
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        $this->updatePermissions();
    }

    protected function updatePermissions()
    {
        $this->attachPermissionsByRoleNames([
            'employee' => [
                self::ALIAS . '-widgets-expense-claims-approved'               => 'r',
                self::ALIAS . '-widgets-expense-claims-opened'                 => 'r',
                self::ALIAS . '-widgets-expense-claims-paid'                   => 'r',
                self::ALIAS . '-widgets-payments-amount-received-for-claims'   => 'r',
                self::ALIAS . '-widgets-payments-amount-to-be-paid-for-claims' => 'r',
                self::ALIAS . '-widgets-payments-received-for-claims'          => 'r',
                self::ALIAS . '-widgets-total-claims-amount'                   => 'r',
            ]
        ]);
    }
}
