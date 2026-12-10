<?php

namespace Modules\Salla\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class ShowInSettingsMenu
{
    use Modules, Permissions;

    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('salla')) {
            return;
        }

        $title = trans('salla::general.name');
        if ($this->canAccessMenuItem($title, 'read-salla-settings')) {
            $event->menu->route(
                'salla.settings.edit',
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
