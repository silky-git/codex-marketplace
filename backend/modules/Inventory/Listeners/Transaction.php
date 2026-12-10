<?php

namespace Modules\Inventory\Listeners;

use App\Traits\Jobs;
use App\Traits\Modules;
use App\Models\Document\Document;
use App\Models\Document\DocumentItem;
use App\Events\Banking\TransactionCreated as Event;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\History as InventoryHistory;
use Modules\Inventory\Models\DocumentItem as InventoryDocumentItem;
use App\Models\Common\Company;


class Transaction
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

        if (!$event->transaction->document_id) {
            return;
        }

        if (
            $event->transaction->document->status == 'sent' ||
            $event->transaction->document->status == 'received' ||
            $event->transaction->document->status == 'partial' ||
            $event->transaction->document->status == 'viewed'
        ) {
            return;
        }

        foreach ($event->transaction->document->items as $document_item) {
            if (isset($document_item->item_type) && $document_item->item_type == 'bundle') {
                $documentBundleItems = $document_item->item->items;
                $documentBundleItems = collect($documentBundleItems)->map(function ($item)  use ($document_item) {
                    $item->quantity = $document_item->quantity;
                    $item->document_item_id = $document_item->id;
                    $item->documnet_item_type = get_class($document_item);
                    return $item;
                });
                $this->prepareBundleItems($documentBundleItems, $event);
            } else {
                $item = $document_item->item;
                $item->document_item_id = $document_item->id;
                $item->quantity = $document_item->quantity;
                $item->documnet_item_type = get_class($document_item);
                $this->createTransaction($event, $item);
            }
        }
    }

    public function prepareBundleItems($bundleItems, $event)
    {
        foreach ($bundleItems as $item) {
            $this->createTransaction($event, $item);
        }
    }
    public function createTransaction($event, $document_item)
    {
        $operation_type = config('type.operation.' . $event->transaction->document->type);

        $order_type = $event->transaction->document->order_number;
        if ($order_type) {
            $sales_order = Document::where('document_number', $order_type)->first();
            $order_type = !empty($sales_order) ? $sales_order->type : null;
        }

        if (! $operation_type) {
            return;
        }

        $user = user();

        if (!$user) {
            $company = Company::find($document_item->company_id);

            $user = $company->users()->first();
        }
        $warehouse_id = InventoryDocumentItem::where('document_id', $event->transaction->document->id)
            ->where('document_item_id', $document_item->document_item_id)
            ->value('warehouse_id');

        $inventory_item = InventoryItem::with('batch')->where('warehouse_id', $warehouse_id)
            ->where('item_id', $document_item->item_id)
            ->first();

        if (!$inventory_item) {
            return;
        }

            if ($order_type == 'sales-order' && $operation_type == 'negative') {
                $sales_order_item_qty = DocumentItem::where('document_id', $sales_order->id)->where('item_id', $inventory_item->item_id)->value('quantity');

                $inventory_item->reserved_stock -= (float) $sales_order_item_qty;
                $inventory_item->opening_stock += (float) $sales_order_item_qty;
            }

            if ($operation_type == 'negative') {

                $inventory_item->opening_stock -= (float) $document_item->quantity;

                if(isset($inventory_item->batch)){
                    $inventory_item->batch->total_opening_stock -= (float) $document_item->quantity;
                    $inventory_item->batch->save();
                }

            } else {
                $inventory_item->opening_stock += (float) $document_item->quantity;
            }

        $inventory_item->save();

        InventoryHistory::where('type_type', get_class($document_item))
            ->where('type_id', $document_item->document_item_id)
            ->delete();

        $history_data = [
            'company_id' => $document_item->company_id,
            'user_id' => $user->id ?? $event->transaction->document->created_by,
            'item_id' => $document_item->item_id,
            'type_id' => $document_item->document_item_id,
            'type_type' => $document_item->documnet_item_type,
            'warehouse_id'  => !empty($warehouse_id) ? $warehouse_id : setting('inventory.default.warehouse'),
            'quantity' => $document_item->quantity,
        ];

        $this->ajaxDispatch(new CreateHistory($history_data));
    }
}
