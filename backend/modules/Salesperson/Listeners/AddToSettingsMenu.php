<?php

namespace Modules\Salesperson\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class AddToSettingsMenu
{
    use Modules, Permissions;
    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        if (! $this->moduleIsEnabled('salesperson')) {
            return;
        }

        $title = trans('salesperson::general.name');

        if ($this->canAccessMenuItem($title, 'read-employees-settings')) {
            $event->menu->route('salesperson.settings.edit', $title, [], 251, ['icon' => 'person_pin', 'search_keywords' => trans('salesperson::general.description')]);
        }
    }
}
