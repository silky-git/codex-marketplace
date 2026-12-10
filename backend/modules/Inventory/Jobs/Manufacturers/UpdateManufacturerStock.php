<?php

namespace Modules\Inventory\Jobs\Manufacturers;

use App\Abstracts\Job;
use App\Models\Common\Item;
use Illuminate\Support\Facades\DB;
use Modules\CompositeItems\Models\CompositeItem;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Models\Manufacturer;
use Modules\Inventory\Models\ManufacturerItem;

class UpdateManufacturerStock extends Job
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param  $request
     */
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return Manufacturer
     */
    public function handle()
    {
        // get the composed item
        $compositeItem = CompositeItem::where('item_id', $this->request->item_id)->first();
        // get the composed item components
        $compositeItemComponents = $compositeItem->composite_items;
        // get the original item from the composed item
        $item = Item::where('id', $compositeItem->item_id)->first();
        // update item stock (add the manufactured quantity to the stock)
        $inventory_item = $item->inventory()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $item->default_warehouse_id)
            ->first();

        if (!$inventory_item) {
            $inventory_item = $this->createInventoryItem($item);
        } else {
            $inventory_item->opening_stock += (float) $this->request->quantity;
            $inventory_item->save();
        }
        $quantity = (float) $this->request->quantity;
        $historyData = $this->prepareHistoryData($inventory_item, $quantity, 'Addition');
        $this->dispatch(new CreateHistory($historyData));

        // update compontents stock (deduct the used components quantity from the stock)
        foreach ($compositeItemComponents as $component) {
            $item = Item::where('id', $component->item_id)->first();
            $inventory_item = $item->inventory()
                ->where('item_id', $item->id)
                ->where('warehouse_id', $item->default_warehouse_id)
                ->first();

            if (!$inventory_item) {
                $inventory_item = $this->createInventoryItem($item);
            } else {
                $inventory_item->opening_stock -= $component->quantity * (float) $this->request->quantity;
                $inventory_item->save();
            }
            $quantity = $component->quantity * (float) $this->request->quantity;
            $historyData = $this->prepareHistoryData($inventory_item, $quantity, 'Deduction');
            $this->dispatch(new CreateHistory($historyData));
        }

        info('done');
    }

    public function createInventoryItem($item)
    {
        $item_data = [
            'company_id' => company_id(),
            'item_id' => $item->id,
            'opening_stock' => $this->request->quantity,
            'opening_stock_value' => $this->request->quantity,
            'reorder_level' => 0,
            'warehouse_id' => $item->default_warehouse_id,
            'default_warehouse' => true,
            'sku' => rand(1000, 10000),
            'unit' => $item->unit,
            'returnable' => false,
        ];

        $inventory_item = $this->dispatch(new CreateInventoryItem($item_data));
        return $inventory_item;
    }

    public function prepareHistoryData($manufacturerItem, $quantity, $type)
    {
        $historyData = [
            'company_id' => company_id(),
            'user_id' => user()->id,
            'item_id' => $manufacturerItem->item_id,
            'type_id' => $manufacturerItem->item_id,
            'type_type' => "Modules\Inventory\Models\ManufacturerItem" . $type,
            'warehouse_id' => $manufacturerItem->item->default_warehouse_id,
            'quantity' => $quantity,
        ];

        return $historyData;
    }
}
