<?php

namespace Modules\Shopify\Listeners;

use App\Events\Module\Installed as Event;
use App\Models\Auth\Permission;
use App\Traits\Permissions;

class FinishInstallation
{
    use Permissions;

    public $alias = 'shopify';

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != 'shopify') {
            return;
        }

        $this->updatePermissions();
    }

    protected function updatePermissions()
    {
        // Check if already exists
        if ($p = Permission::where('name', 'read-shopify-settings')->value('id')) {
            return;
        }

        $this->attachPermissionsToAdminRoles([
            $this->alias . '-settings' => 'r,u',
        ]);
    }
}
