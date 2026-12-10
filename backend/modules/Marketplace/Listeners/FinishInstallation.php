<?php

namespace Modules\Marketplace\Listeners;

use App\Events\Module\Installed as Event;
use App\Traits\Permissions;
use Artisan;

class FinishInstallation
{
    use Permissions;

    public $alias = 'marketplace';

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != $this->alias) {
            return;
        }

        $this->callSeeds();
    }

    protected function callSeeds()
    {
        // Artisan::call('db:seed', [
        //     '--class' => 'Modules\Marketplace\Database\Seeds\MarketplaceCategorySeeder',
        // ]);
    }
}
