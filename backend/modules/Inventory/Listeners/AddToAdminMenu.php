<?php

namespace Modules\Inventory\Listeners;

use App\Events\Menu\AdminCreated as Event;
use App\Traits\Modules;
use App\Traits\Permissions;
use Modules\Inventory\Events\AdminMenu;

class AddToAdminMenu
{
    use Permissions, Modules;

    /**
     * Handle the event.
     *
     * @param  Event $event
     * @return void
     */
    public function handle(Event $event)
    {
        if (!$this->moduleIsEnabled('inventory')) {
            return;
        }

        $event->menu->removeByTitle(trim(trans_choice('general.items', 2)));

        $title = trim(trans('inventory::general.name'));
        $event->menu->dropdown($title, function ($sub) use ($title) {
            $title = trim(trans_choice('general.items', 2));
            if ($this->canAccessMenuItem($title, 'read-common-items')) {
                $sub->route('inventory.items.index', $title, [], 10, []);
            }

            $title = trim(trans_choice('general.batches', 1));
            if ($this->canAccessMenuItem($title, 'read-common-items')) {
                $sub->route('inventory.batches.index', $title, [], 10, []);
            }

            $title = trim(trans_choice('general.categories', 2));
            if ($this->canAccessMenuItem($title, 'read-settings-categories')) {
                $sub->route('item.categories.index', $title, [], 20, []);
            }

            $title = trim(trans_choice('inventory::general.item_groups', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-item-groups')) {
                $sub->route('inventory.item-groups.index', $title, [], 20, []);
            }

            $title = trim(trans_choice('inventory::general.variants', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-variants')) {
                $sub->route('inventory.variants.index', $title, [], 30, []);
            }



            $title = trim(trans_choice('inventory::general.bundles', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-bundles')) {
                $sub->route('inventory.bundles.index', $title, [], 30, []);
            }

            $title = trim(trans_choice('inventory::general.modifiers', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-modifiers')) {
                $sub->route('inventory.modifiers.index', $title, [], 28, []);
            }

            $title = trim(trans_choice('inventory::general.modifiers-group', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-modifiers')) {
                $sub->route('inventory.modifiers-group.index', $title, [], 29, []);
            }

            $title = trim(trans_choice('inventory::general.manufacturers', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-manufacturers')) {
                $sub->route('inventory.manufacturers.index', $title, [], 40, []);
            }

            $title = trim(trans_choice('inventory::general.transfer_orders', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-transfer-orders')) {
                $sub->route('inventory.transfer-orders.index', $title, [], 50, []);
            }

            $title = trim(trans_choice('inventory::general.adjustments', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-adjustments')) {
                $sub->route('inventory.adjustments.index', $title, [], 60, []);
            }

            $title = trim(trans_choice('inventory::general.warehouses', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-warehouses')) {
                $sub->route('inventory.warehouses.index', $title, [], 70, []);
            }

            $title = trim(trans_choice('inventory::general.histories', 2));
            if ($this->canAccessMenuItem($title, 'read-inventory-histories')) {
                $sub->route('inventory.histories.index', $title, [], 80, []);
            }
        }, 11, [
            'title' => $title,
            'icon' => 'inventory_2'
        ]);

        $user = user();

        $can_read_fulfillment = $user->can('read-warehouse-fulfillment');
        if (!$can_read_fulfillment) {
            return;
        }


        $title_Fulfillment = trim(trans_choice('inventory::fulfillments.name',2));
        $event->menu->dropdown($title_Fulfillment,function ($item) use($title_Fulfillment) {
            $title_Fulfillment = trim(trans_choice('inventory::fulfillments.name', 2));
            if ($this->canAccessMenuItem($title_Fulfillment, 'read-warehouse-fulfillment')) {
                $item->route('warehouse.fulfillment.index', $title_Fulfillment, [], 10, []);
            }

            $title_Fulfillment = trim(trans_choice('inventory::qualitymeasures.name', 2));
            if ($this->canAccessMenuItem($title_Fulfillment, 'read-warehouse-fulfillment')) {
                $item->route('inventory.quality-measures.index', $title_Fulfillment, [], 10, []);
            }
        },11,[
            'title' => $title_Fulfillment,
            'icon' => 'inventory_2'
        ]);
        event(new AdminMenu($event->menu));
    }
}
