<?php

namespace Modules\DoubleEntry\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class ShowInSettings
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
        if (!$this->moduleIsEnabled('double-entry')) {
            return;
        }

        $title = trim(trans('double-entry::general.name'));
        $coa = trim(trans_choice('double-entry::general.settings.name',2));

        if (!$this->canAccessMenuItem($title, 'read-double-entry-settings')) {
            return;
        }

        $event->menu->route('double-entry.settings.edit', $title, [], 110, ['icon' => 'balance', 'search_keywords' => trans('double-entry::general.search_keywords')]);

        $event->menu->route('double-entry.types-settings.index', $coa, [], 110, ['icon' => 'balance', 'search_keywords' => trans('double-entry::general.search_keywords')]);
    }
}
