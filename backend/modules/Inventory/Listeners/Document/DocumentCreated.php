<?php

namespace Modules\Inventory\Listeners\Document;

use App\Traits\Modules;
use App\Models\Document\Document;
use App\Events\Document\DocumentCreated as Event;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\History as InventoryHistory;
use Modules\Inventory\Models\DocumentItem as InventoryDocumentItem;
use App\Traits\Jobs;

class DocumentCreated
{
    use Modules, Jobs;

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
        
        $operation_type = config('type.operation.' . $event->document->type);

        $user = user();

        if ($operation_type != 'reserved') {
            return;
        }

        foreach ($event->document->items as $document_item) {
            $warehouse_id = InventoryDocumentItem::where('document_id', $event->document->id)->where('document_item_id', $document_item->id)->value('warehouse_id');

            $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)->where('item_id', $document_item->item_id)->first();

            if (empty($inventory_item)) {
                continue;
            }

            if ($operation_type == 'reserved') {
                $inventory_item->opening_stock -= (float) $document_item->quantity;
                $inventory_item->reserved_stock += (float) $document_item->quantity;
            }

            $inventory_item->save();

            InventoryHistory::where('type_type', get_class($document_item))->where('type_id', $document_item->id)->delete();

            $history_data = [
                'company_id' => $document_item->company_id,
                'user_id' => $user->id ?? $event->document->created_by,
                'item_id' => $document_item->item->id,
                'type_id' => $document_item->id,
                'type_type' => get_class($document_item),
                'warehouse_id'  => !empty($warehouse_id) ? $warehouse_id : setting('inventory.default.warehouse'),
                'quantity' => $document_item->quantity,
            ];

            $this->ajaxDispatch(new CreateHistory($history_data));
        }
    }
}
