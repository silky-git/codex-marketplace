<?php

namespace Modules\Inventory\Jobs\Adjustments;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Common\Company;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Models\Adjustment;
use Modules\Inventory\Events\AdjustmentCreated;
use Modules\Inventory\Jobs\Adjustments\CreateAdjustmentItem;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Models\Item as InventoryItem;

class CreateAdjustment extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Adjustment
    {


        \DB::transaction(function () {
            $this->model = Adjustment::create($this->request->all());
            foreach ($this->request->items as $item) {
                $this->sourceChangeQuantity($item,$this->model->warehouse_id,$this->model->bin_location);
                if ($this->request['to_warehouse_id']){
                    $this->distinationChangeQuantity($item,$this->model->to_warehouse_id,$this->model->to_bin_location);
                }
                $adjustment_item_request = [
                    'company_id'        => company_id(),
                    'adjustment_id'     => $this->model->id,
                    'item_id'           => $item['item_id'],
                    'item_quantity'     => $item['item_quantity'],
                    'adjusted_quantity' => $item['adjusted_quantity'],
                ];

                $this->dispatch(new CreateAdjustmentItem($adjustment_item_request));

                $user = user();

                if (empty($user)) {
                    $company = Company::find(company_id());
                    $user = $company->users()->first();
                }

                $history_data = [
                    'company_id'    => company_id(),
                    'user_id'       => $user->id,
                    'item_id'       => $item['item_id'],
                    'type_id'       => $this->model->id,
                    'type_type'     => get_class($this->model),
                    'warehouse_id'  => $this->model->warehouse_id,
                    'quantity'      => $item['adjusted_quantity'],
                ];

                $this->dispatch(new CreateHistory($history_data));
            }

            event(new AdjustmentCreated($this->model));
        });

        return $this->model;
    }

    public function sourceChangeQuantity($item,$warehouse, $bin_location=null)
    {
        $inventory_item = InventoryItem::where('warehouse_id', $warehouse)
            ->when($bin_location, function ($q) use ($bin_location){
                return $q->where('bin_location_id', $bin_location);
            })
            ->where('item_id', $item['item_id'])->first();
       $new_quantity = $inventory_item->opening_stock - $item['adjusted_quantity'];

       $inventory_item->update(['opening_stock' => $new_quantity]);
    }

    public function distinationChangeQuantity($item,$warehouse_id, $bin_location=null)
    {
        $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)
            ->when($bin_location, function ($q) use ($bin_location){
                return $q->where('bin_location_id', $bin_location);
            })
            ->where('item_id', $item['item_id'])->first();
        if (empty($inventory_item)){
            $inventory_item_request = [
                'company_id' => $inventory_item->company_id,
                'item_id' => $item->item_id,
                'opening_stock' => $item->transfer_quantity,
                'opening_stock_value' => $item->transfer_quantity,
                'warehouse_id' => $warehouse_id,
                'bin_location_id' => $bin_location,
                'sku' => $inventory_item->sku,
                'created_from' => $item->created_from,
                'created_by' => $item->created_by,
                'batch_id' => $item->batch_id,
                'barcode' => $inventory_item->barcode,
            ];

            $inventory_item_created = $this->dispatch(new CreateInventoryItem($inventory_item_request));
        } else{
            $destination_quantity = $inventory_item->opening_stock + $item['adjusted_quantity'];

            $inventory_item_updated = $inventory_item->update(['opening_stock' => $destination_quantity]);
        }
    }
}
