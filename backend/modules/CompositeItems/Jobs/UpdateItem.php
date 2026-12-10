<?php

namespace Modules\CompositeItems\Jobs;

use App\Abstracts\Job;
use App\Models\Common\Company;
use App\Interfaces\Job\ShouldUpdate;
use Modules\CompositeItems\Models\Item;
use Modules\CompositeItems\Models\CompositeItem;
use App\Jobs\Common\UpdateItem as CoreUpdateItem;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Jobs\Modifiers\UpdateModifiersItem;

class UpdateItem extends Job implements ShouldUpdate
{
    public function handle()
    {
        \DB::transaction(function () {
            $requestData =$this->request->all();
            $requestData['returnable'] = isset($this->request->returnable) && in_array($this->request->returnable,['true',1,'1']) ? 1 : 0;
            $this->request->replace($requestData);
            
            $this->model = $this->dispatch(new CoreUpdateItem($this->model, $this->request));

            $composite_item = CompositeItem::where('item_id', $this->model->id)->first();

            if (isset($this->request->returnable) && ($this->request->returnable == 'true' || $this->request->returnable == '1')) {
                $returnable = 1;
            } else {
                $returnable = 0;
            }

            $user = user();

            if (empty($user)) {
                $company = Company::find($this->model->company_id);
                $user = $company->users()->first();
            }

            if (isset($this->request->track_inventory) && ($this->request->track_inventory == 'true' || $this->request->track_inventory == '1')) {
                $track_inventory = 1;

                $inventory_item_request = [
                    'company_id'            => $this->model->company_id,
                    'item_id'               => $this->model->id,
                    'opening_stock'         =>  0,
                    'opening_stock_value'   =>  0,
                    'warehouse_id'          => $this->request->items[0]['warehouse_id'],
                    'default_warehouse'     => 1,
                    'sku'                   => $this->request->sku,
                    'unit'                  => $this->request->unit,
                    'returnable'            => $this->request->returnable ?? null,
                    'barcode'               => $this->request->barcode ?? '',
                ];

                $this->dispatch(new CreateInventoryItem($inventory_item_request));

                $history_request = [
                    'company_id'    => $this->model->company_id,
                    'user_id'       => $user->id,
                    'item_id'       => $this->model->id,
                    'type_id'       => $this->model->id,
                    'type_type'     => get_class($this->model),
                    'warehouse_id'  => $this->request->items[0]['warehouse_id'],
                    'quantity'      => $estimate_stock ?? 0,
                ];

                $this->dispatch(new CreateHistory($history_request));
            } else {
                $track_inventory = 0;
            }

            $composite_item_request = [
                'company_id'        => $this->model->company_id,
                'item_id'           => $this->model->id,
                'sku'               => $this->request->sku ?? null,
                'unit'              => $this->request->unit ?? null,
                'returnable'        => $returnable ?? null,
                'barcode'           => $this->request->barcode ?? null,
                'track_inventory'   => $track_inventory,
            ];

            $composite_item = $this->dispatch(new UpdateCompositeItem($composite_item, $composite_item_request));

            Item::where('composite_item_id', $composite_item->id)->delete();

            foreach ($this->request->items as $item) {
                $composite_item_item_request = [
                    'company_id'        => $this->model->company_id,
                    'item_id'           => $item['item_id'],
                    'quantity'          => $item['quantity'],
                    'composite_item_id' => $composite_item->id,
                    'warehouse_id'      => $item['warehouse_id'] ?? null,
                ];

                $this->dispatch(new CreateCompositeItemItem($composite_item_item_request));
            }

            $this->Dispatch(new UpdateModifiersItem($this->model, $this->request));

        });

        return $this->model;
    }
}
