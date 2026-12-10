<?php

namespace Modules\Expenses\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class ShowInSettingsMenu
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
        if (!$this->moduleIsEnabled('expenses')) {
            return;
        }

        $title = trans('expenses::general.name');

        if ($this->canAccessMenuItem($title, 'read-expenses-settings')) {
            $event->menu->route('expenses.settings.edit', $title, [], 100, ['icon' => 'badge', 'search_keywords' => trans('expenses::general.description')]);
        }
    }
}