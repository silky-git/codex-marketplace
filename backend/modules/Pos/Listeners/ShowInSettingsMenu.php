<?php

namespace Modules\Pos\Listeners;

use App\Events\Menu\SettingsCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;

class ShowInSettingsMenu
{
    use Modules, Permissions;

    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('pos')) {
            return;
        }

        $title = trans('pos::general.name');
        if ($this->canAccessMenuItem($title, 'read-pos-settings')) {
            $event->menu->route(
                'pos.settings.edit',
                $title,
                [],
                100,
                [
                    'icon'            => 'point_of_sale',
                    'search_keywords' => trans('pos::general.description'),
                ]
            );
        }


        $title = trans('pos::settings.exhibition_integration.title');
        if ($this->canAccessMenuItem($title, 'read-pos-exhibition-settings')) {
            $event->menu->route(
                'pos.exhibition.settings.edit',
                $title,
                [],
                100,
                [
                    'icon'            => 'point_of_sale',
                    'search_keywords' => trans('pos::general.description'),
                ]
            );
        }

        $title = trans('pos::settings.nami.title');
        if ($this->canAccessMenuItem($title, 'read-pos-settings')) {
            $event->menu->route(
                'pos.nami.settings.edit',
                $title,
                [],
                100,
                [
                    'icon'            => 'terminal',
                    'search_keywords' => trans('pos::settings.nami.description'),
                ]
            );
        }
    }
}
