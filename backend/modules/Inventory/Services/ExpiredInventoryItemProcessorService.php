<?php

namespace Modules\Inventory\Services;

use App\Traits\Documents;
use Illuminate\Support\Facades\Bus;
use Modules\Marketplace\Http\Traits\OrderTrait;
use Carbon\Carbon;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Jobs\TransferOrders\CreateTransferOrder;
use Modules\Inventory\Traits\Inventory as InventoryTrait;

class ExpiredInventoryItemProcessorService
{
    use Documents, OrderTrait, InventoryTrait;

    /**
     * Handle the processing of expired inventory items.
     *
     * @param InventoryItem $inventoryItem
     * @return void
     */
    public function handle(InventoryItem $inventoryItem)
    {
        if ($this->isExpired($inventoryItem)) {
            $this->moveToSpoilageWarehouse($inventoryItem);
        }
    }

    /**
     * Check if the inventory item is expired.
     *
     * @param InventoryItem $inventoryItem
     * @return bool
     */
    protected function isExpired(InventoryItem $inventoryItem): bool
    {
        return $inventoryItem->expire_date <= Carbon::today();
    }

    /**
     * Move the expired inventory item to the spoilage warehouse.
     *
     * @param InventoryItem $inventoryItem
     * @return void
     */
    protected function moveToSpoilageWarehouse(InventoryItem $inventoryItem): void
    {
        $spoilageWarehouseId = setting('inventory.spoilage_warehouse');

        if ($spoilageWarehouseId) {
            $transferOrderData = $this->prepareTransferOrderData($inventoryItem, $spoilageWarehouseId);
            Bus::dispatch(new CreateTransferOrder($transferOrderData));
        }
    }

    /**
     * Prepare the transfer order data.
     *
     * @param InventoryItem $inventoryItem
     * @param int $spoilageWarehouseId
     * @return array
     */
    protected function prepareTransferOrderData(InventoryItem $inventoryItem, int $spoilageWarehouseId): array
    {
        return [
            'transfer_order' => $this->getNextTransferOrderName(),
            'transfer_order_number' => $this->getNextTransferOrderNumber(),
            'items' => [
                [
                    'item_quantity' => $inventoryItem->opening_stock,
                    'transfer_quantity' => $inventoryItem->opening_stock,
                    'item_id' => $inventoryItem->item_id,
                    'batch_id' => $inventoryItem->batch_id,
                ],
            ],
            'item_backup' => [
                [
                    'item_quantity' => null,
                    'transfer_quantity' => null,
                ],
            ],
            'date' => Carbon::now()->format('Y-m-d'),
            'source_warehouse_id' => $inventoryItem->warehouse_id,
            'destination_warehouse_id' => $spoilageWarehouseId,
            'company_id' => $inventoryItem->company_id,
        ];
    }
}
