<?php

namespace Modules\Shopify\Listeners;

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
        if (!$this->moduleIsEnabled('shopify')) {
            return;
        }

        $title = trans('shopify::general.name');

        if ($this->canAccessMenuItem($title, 'read-shopify-settings')) {
            $event->menu->route('shopify.settings.edit', $title, [], 100, ['icon' => 'simple-icons-shopify', 'search_keywords' => trans('shopify::general.description')]);
        }
    }
}
