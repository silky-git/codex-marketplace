<?php

declare(strict_types=1);

namespace Modules\Warehouse\Services;

use App\Models\Document\Document;
use Modules\Inventory\Models\Warehouse;

class FulfillmentOrderItemsSorter
{
    /**
     * Constructor
     * @param Modules\Inventory\Models\Warehouse $warehouse
     * @param App\Models\Document\Document $document
     */
    public function __construct(Warehouse $warehouse, Document $document)
    {
        $this->warehouse = $warehouse;
        $this->document = $document;
        $this->items = $document->items;
    }

    /**
     * Gets Document Items with warehouse stock availabilty
     * @return \Illuminate\Support\Collection
     */
    public function result(): \Illuminate\Support\Collection
    {
        return $this->sortItems();
    }

    /**
     * Sort Warehouse and document items
     * @return \Illuminate\Support\Collection
     */
    private function sortItems(): \Illuminate\Support\Collection
    {
        return collect($this->items)->map(function ($document_item) {
            $selected_item = collect($this->warehouse->items)
                ->where('item_id', $document_item->item_id)->first();
            $document_item['stock_availability'] = $this->quantityComparison($selected_item, $document_item);
            return $document_item;
        });
    }

    /**
     * Checks if warehouse has sufficient items 
     * @param \Illuminate\Support\Collection $selected_item
     * @param \Illuminate\Support\Collection $document_item
     * @return Boolean
     */
    private function quantityComparison($selected_item, $document_item): bool
    {
        if (!is_null($selected_item)) {
            $warehouse_stock = (!is_null($selected_item->opening_stock))
                ? $selected_item->opening_stock
                : 0.00;

            return ($warehouse_stock >= $document_item->quantity) ? true : false;
        }

        return false;
    }
}
