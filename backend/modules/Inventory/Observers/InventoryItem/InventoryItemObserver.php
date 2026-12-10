<?php

namespace Modules\Inventory\Observers\InventoryItem;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Item;
use Modules\Inventory\Notifications\ItemReorderLevel;
use Modules\Inventory\Notifications\ItemReservedStock;
use Modules\Inventory\Services\ItemReorderService;

class InventoryItemObserver
{
    protected $itemReorderService;

    const REORDER_REMINDED = "1";
    const REORDER_NOT_REMINDED = "0";
    const RESERVED_STOCK_REMINDED = "1";
    const RESERVED_STOCK_NOT_REMINDED = "0";

    public function __construct(ItemReorderService $itemReorderService)
    {
        $this->itemReorderService = $itemReorderService;
    }

    /**
     * Listen to the updating event.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @return void
     */
    public function updating(Item $item)
    {
        try {
            if ($this->shouldRemindReorder($item)) {
                $this->sendNotifications($item, ItemReorderLevel::class);
                $item->reorder_reminded = self::REORDER_REMINDED;
                $this->itemReorderService->processReorder($item);
            } elseif ($this->shouldResetReorderRemind($item)) {
                $item->reorder_reminded = self::REORDER_NOT_REMINDED;
            }

            if ($this->shouldRemindReservedStock($item)) {
                $this->sendNotifications($item, ItemReservedStock::class);
                $item->reserved_stock_reminder = self::RESERVED_STOCK_REMINDED;
            } elseif ($this->shouldResetReservedStockRemind($item)) {
                $item->reserved_stock_reminder = self::RESERVED_STOCK_NOT_REMINDED;
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Check if the item should be reminded for reorder.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @return bool
     */
    private function shouldRemindReorder(Item $item): bool
    {
        return $item->reorder_reminded != self::REORDER_REMINDED
            && isset($item->opening_stock)
            && isset($item->reorder_level)
            && $item->opening_stock <= $item->reorder_level;
    }

    /**
     * Check if the item should cancel reorder reminder.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @return bool
     */
    private function shouldResetReorderRemind(Item $item): bool
    {
        return $item->reorder_reminded == self::REORDER_REMINDED
            && isset($item->opening_stock)
            && isset($item->reorder_level)
            && $item->opening_stock > $item->reorder_level;
    }

    /**
     * Check if the item should be reminded for reserved stock.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @return bool
     */
    private function shouldRemindReservedStock(Item $item): bool
    {
        return $item->opening_stock <= "0"
            && $item->reserved_stock > "0"
            && $item->reserved_stock_reminder == self::RESERVED_STOCK_NOT_REMINDED;
    }

    /**
     * Check if the item should cancel reserved stock reminder flag.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @return bool
     */
    private function shouldResetReservedStockRemind(Item $item): bool
    {
        return $item->reserved_stock_reminder == self::RESERVED_STOCK_REMINDED
            && $item->opening_stock > "0";
    }

    /**
     * Send notifications to users.
     *
     * @param  \Modules\Inventory\Models\Item $item
     * @param  string $notificationClass
     * @return void
     */
    private function sendNotifications(Item $item, string $notificationClass)
    {
        // Load the warehouse, warehouse users, item, and parent warehouse with users
        $item->load(['warehouse', 'warehouse.users', 'item']);

        $users = collect();

        // Add the users of the current warehouse
        $users = $users->merge($item->warehouse->users ?? []);

        $parentWarehouse = $item->warehouse?->parentWarehouse()->withoutGlobalScopes()->first();
        // Add the users of the parent warehouse
        if ($parentWarehouse) {
            $users = $users->merge($parentWarehouse->users ?? []);
        }

        // Remove duplicates from the collection (in case a user is associated with both warehouses)
        $users = $users->unique('id');

        foreach ($users as $user) {
            if ($user->can('read-notifications')) {
                $user->notify(new $notificationClass($item));
            }
        }
    }
}
