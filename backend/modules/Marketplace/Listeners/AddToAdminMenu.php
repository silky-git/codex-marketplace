<?php

namespace Modules\Marketplace\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;
use Modules\Marketplace\Events\AdminMenu;

class AddToAdminMenu
{
    use Permissions, Modules;

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    protected $marketplace_order;
    protected $marketplace_customer_group;
    public function __construct()
    {
        $this->marketplace_order= ['title' => trans_choice('marketplace::general.name', 1), 'icon' => 'shopping_cart'];
        $this->marketplace_customer_group= ['title' => trans_choice('marketplace::general.Customer-group', 1), 'icon' => 'group'];
    }
    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('marketplace')) {
            return;
        }

        if (company()->type === 'business') {
            // $event->menu->route(
            //     'marketplace.home', $this->marketplace_order['title'], [], 10, $this->marketplace_order
            // );
        } elseif (company()->type === 'vendor' &&
            $this->canAccessMenuItem($this->marketplace_order['title'], [
                'read-vendor-orders',
            ])) {

            $event->menu->dropdown($this->marketplace_customer_group['title'], function ($sub) {
                $title = trim(trans_choice('marketplace::general.Customer-group', 2));
                if ($this->canAccessMenuItem($title, 'read-vendor-orders')) {
                    $sub->route('marketplace.customer-group.index', $title, [], 10, []);
                }
            }, 10, $this->marketplace_customer_group);
        }
        event(new AdminMenu($event->menu));
    }
}
