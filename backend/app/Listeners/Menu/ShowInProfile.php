<?php

namespace App\Listeners\Menu;

use App\Events\Menu\ProfileCreated as Event;
use App\Traits\Permissions;

class ShowInProfile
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

        $title = trim(trans('auth.profile'));
        if ($this->canAccessMenuItem($title, 'read-auth-profile')) {
            $menu->route('profile.edit', $title, [(user()?user()->id:admin()->id)], 10, ['icon' => 'people']);
        }

        if (user() && user()->hasRole('customer')) {
            $menu->route('portal.profile.edit', $title, [user()->id], 10, ['icon' => 'badge']);
        }

        $title = trim(trans_choice('general.users', 2));
        if ($this->canAccessMenuItem($title, 'read-auth-users')) {
            $menu->route('users.index', $title, [(user()?user()->id:admin()->id)], 20, ['icon' => 'people']);
        }

        $title = trim(trans_choice('general.roles', 2));
        if ($this->canAccessMenuItem($title, 'read-auth-roles')) {
            $menu->route('roles.index', $title, [], 10, ['icon' => 'menu']);
        }

        // $title = trim(trans_choice('general.permissions', 2));
        // if ($this->canAccessMenuItem($title, 'read-auth-permissions')) {
        //     $menu->route('permissions.index', $title, [], 20, ['icon' => 'key']);
        // }

        $title = trim(trans_choice('general.subscriptions', 2));
        if ($this->canAccessMenuItem($title, 'read-company-subscriptions')) {
            $menu->route('company.subscriptions.index', $title, [], 90, ['icon' => 'receipt']);
        }

        $is_portal = user()->isCustomer() ? 'portal.' : '';

        $title = trim(trans('auth.logout'));
        $menu->route($is_portal .'logout', $title, [(user()?user()->id:admin()->id)], 90, ['icon' => 'power_settings_new', 'class' => 'mt-5']);
    }
}
