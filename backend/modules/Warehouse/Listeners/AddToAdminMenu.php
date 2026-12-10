<?php

namespace Modules\Warehouse\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;
use Modules\Inventory\Events\AdminMenu;

class AddToAdminMenu
{
    use Permissions, Modules;

    public function handle(Event $event)
    {

        if (!$this->moduleIsEnabled('warehouse') || !$this->moduleIsEnabled('inventory')) {
            return;
        }

        $title = trim(trans_choice('warehouse::general.name', 2));
        if ($this->canAccessMenuItem($title, [
            'create-warehouse-zones',
            'read-warehouse-zones',
            'update-warehouse-zones',
            'delete-warehouse-zones',
            'create-warehouse-racks',
            'read-warehouse-racks',
            'update-warehouse-racks',
            'delete-warehouse-racks',
            'create-warehouse-shelves',
            'read-warehouse-shelves',
            'update-warehouse-shelves',
            'delete-warehouse-shelves',
        ])) {
            $event->menu->dropdown($title, function ($sub) {
                $title = trim(trans_choice('warehouse::zones.name', 2));
                if ($this->canAccessMenuItem($title, 'read-warehouse-zones')) {
                    $sub->route('warehouse.zones.index', $title, [], 10, []);
                }
                $title = trim(trans_choice('warehouse::racks.name', 2));
                if ($this->canAccessMenuItem($title, 'read-warehouse-racks')) {
                    $sub->route('warehouse.racks.index', $title, [], 10, []);
                }
                $title = trim(trans_choice('warehouse::shelves.name', 2));
                if ($this->canAccessMenuItem($title, 'read-warehouse-shelves')) {
                    $sub->route('warehouse.shelves.index', $title, [], 10, []);
                }
                $title = trim(trans_choice('warehouse::binLocations.name', 2));
                if ($this->canAccessMenuItem($title, 'read-warehouse-bin-location')) {
                    $sub->route('warehouse.bin-locations.index', $title, [], 10, []);
                }

            }, 11, [
                'title' => $title,
                'icon' => 'warehouse',
            ]);
        }

        // Event is being fired from Inventory module no need to fire it again
        // event(new AdminMenu($event->menu));
    }
}
