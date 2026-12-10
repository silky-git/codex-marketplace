<?php

namespace Modules\Salesperson\Listeners;

use App\Events\Module\Installed as Event;
use Artisan;

class FinishIEmployeesInstallation
{
    /**
     * Handle the event.
     *
     * @param  Event $event
     *
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != 'employees') {
            return;
        }

        $this->callSeeds();
    }

    protected function callSeeds()
    {
        Artisan::call('company:seed', [
            'company' => company_id(),
            '--class' => 'Modules\Salesperson\Database\Seeds\Install',
        ]);
    }
}
