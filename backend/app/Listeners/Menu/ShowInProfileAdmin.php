<?php

namespace App\Listeners\Menu;

use App\Events\Menu\ProfileAdminCreated as Event;
use App\Traits\Permissions;

class ShowInProfileAdmin
{
    use Permissions;

    /**
     * Handle the event.
     *
     * @param  $event
     * @return void
     */
    public function handle(Event $event)
    {
        $menu = $event->menu;
        $title = trim(trans('auth.logout'));
        $menu->route('logout.admin', $title, [], 90, ['icon' => 'power_settings_new', 'class' => 'mt-5']);

    }
}
