<?php

namespace Modules\Employees\Listeners\Update;

use App\Abstracts\Listeners\Update as Listener;
use App\Events\Install\UpdateFinished as Event;
use App\Models\Auth\Role;
use App\Models\Common\Widget;
use App\Traits\Permissions;
use Illuminate\Support\Facades\Artisan;

class Version300 extends Listener
{
    use Permissions;

    const ALIAS = 'employees';

    const VERSION = '3.0.0';

    public function handle(Event $event)
    {
        if ($this->skipThisUpdate($event)) {
            return;
        }

        Artisan::call('module:migrate', ['alias' => self::ALIAS, '--force' => true]);

        // c=create, r=read, u=update, d=delete
        $this->attachPermissionsToAdminRoles([
            $this->alias . '-settings' => 'r,u',
            $this->alias . '-departments' => 'c,r,u,d',
        ]);
    }
}
