<?php

namespace Modules\Expenses\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished;
use App\Traits\Jobs;
use App\Traits\Permissions;

class Version101 extends Listener
{
    use Jobs, Permissions;

    const ALIAS = 'expenses';

    const VERSION = '1.0.1';

    public function handle(UpdateFinished $event): void
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        $this->updatePermissions();
    }

    protected function updatePermissions()
    {
        $this->attachPermissionsToAdminRoles([
            self::ALIAS . '-paid-expense-claims' => 'u',
        ]);
    }
}
