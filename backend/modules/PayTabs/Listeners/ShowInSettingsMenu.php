<?php

namespace Modules\PayTabs\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class ShowInSettingsMenu
{
    use Modules, Permissions;

    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('pay-tabs')) {
            return;
        }

        $title = trans('pay-tabs::general.name');
        if ($this->canAccessMenuItem($title, 'read-pay-tabs-settings')) {
            $event->menu->route(
                'pay-tabs.settings.edit',
                $title,
                [],
                50,
                [
                    'icon'            => 'credit_card',
                    'search_keywords' => trans('pos::general.description'),
                ]
            );
        }
    }
}
