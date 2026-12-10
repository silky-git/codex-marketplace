<?php

namespace Modules\Pos\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Permissions;

class AddToAdminMenu
{
    use Permissions;

    public function handle(Event $event)
    {
        $title = trim(trans('pos::general.name'));
        if ($this->canAccessMenuItem($title, ['read-pos-main', 'read-pos-orders'])) {
            $event->menu->dropdown($title, function ($sub) use ($title) {
                if ($this->canAccessMenuItem($title, 'read-pos-main')) {
                    $sub->route('pos.pos', $title, [], 10, ['target' => '_blank']);
                }

                $title = trans_choice('pos::general.orders', 2);
                if ($this->canAccessMenuItem($title,'read-pos-orders')) {
                    $sub->route('pos.orders.index', $title, [], 20, []);
                }

                $title = trans_choice('pos::general.promotions', 2);
                if ($this->canAccessMenuItem($title,'read-pos-promotions')) {
                    $sub->route('pos.promotions.index', $title, [], 30, []);
                }
                
                $title = trans_choice('pos::general.cash_register', 2);
                if ($this->canAccessMenuItem($title,'read-pos-shift')) {
                    $sub->route('pos.cash-register.shift', $title, [], 20, []);
                }
            }, 51, ['icon' => 'point_of_sale']);
        }
    }
}
