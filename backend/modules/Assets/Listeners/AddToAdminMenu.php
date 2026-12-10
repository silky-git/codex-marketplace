<?php

namespace Modules\Assets\Listeners;

use App\Traits\Modules;
use Modules\Employees\Events\HRDropdownCreated as Event;

class AddToAdminMenu
{
    use Modules;

    public function handle(Event $event)
    {
//        if ($this->moduleIsDisabled('assets')) {
//            return;
//        }
//
//        $user = user();
//
//        if ($user->can('read-assets-assets')) {
//            $event->menu->route('assets.assets.index', trans('assets::general.name'), [], 50, []);
//        }
    }
}
