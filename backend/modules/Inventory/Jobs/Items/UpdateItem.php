<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use App\Jobs\Common\UpdateItem as CoreUpdateItem;
use App\Models\Common\Company;
use App\Models\Common\Item;
use Exception;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Histories\UpdateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Jobs\Items\UpdateInventoryItem;
use Modules\Inventory\Models\History;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Traits\Barcode;
use Modules\Inventory\Jobs\Modifiers\UpdateModifiersItem;
use App\Models\Setting\Category;

class UpdateItem extends Job implements ShouldUpdate
{
    use Barcode;

    public function handle(): Item
    {
        //$this->authorize();

        $categoryHasBatches = Category::find($this->request->category_id)->has_batches ?? false;
        $requestData = $this->request->all();
        $requestData['is_raw_material'] = isset($this->request->is_raw_material) && ($this->request->is_raw_material == 'true' || $this->request->is_raw_material == '1') ? 1 : 0;
        $requestData['is_made_in_saudi'] = isset($this->request->is_made_in_saudi) && ($this->request->is_made_in_saudi == 'true' || $this->request->is_made_in_saudi == '1') ? 1 : 0;
        $requestData['category_has_batches'] = $categoryHasBatches;
        $this->request->replace($requestData);

        return DB::transaction(function () {

            $this->model = $this->dispatch(new CoreUpdateItem($this->model, $this->request));

            if ($this->model->inventory()->value('barcode') != $this->request->barcode) {
                $this->setBarcode($this->model, $this->request->barcode);
            }

            if (!empty($this->request->items) && $this->request->get('track_inventory') == 'true') {
                $request_item_id = [];
                foreach ($this->request->items as $request) {
                    if (isset($request['id'])) {
                        $request_item_id[] = $request['id'];
                    }
                }

                $user = user();

                if (empty($user)) {
                    $company = Company::find($this->model->company_id);
                    $user = $company->users()->first();
                }

                $inventoryItemId = $this->model->inventory()->pluck('id')->toArray();

                if(empty($inventoryItemId)){
                    $inventoryItemId = DB::table('inventory_items')->where('item_id', $this->model->item_id)->pluck('id')->toArray();
                }

                foreach ($inventoryItemId as $inventory_item_id) {

                    if (in_array($inventory_item_id, $request_item_id)) {
                        // dd($this->request->items);
                        foreach ($this->request->items as $request_item) {

                            if ($request_item['default_warehouse'] == 'true') {
                                $request_item['default_warehouse'] = 1;
                            } elseif ($request_item['default_warehouse'] == 'false') {
                                $request_item['default_warehouse'] = 0;
                            }

                            $inventoryWarehouse = $this->model->inventory()->pluck('warehouse_id')->toArray();

                            if(empty($inventoryWarehouse)){
                                $inventoryWarehouse = DB::table('inventory_items')->where('item_id', $this->model->item_id)->pluck('warehouse_id')->toArray();
                            }
                            // $inventoryBinlocations = $this->model->inventory()->pluck('bin_location_id')->toArray();
                            // && in_array($request_item['bin_location_id'], $inventoryBinlocations)
                            if (in_array($request_item['warehouse_id'], $inventoryWarehouse)) {

                                $inventory_item = InventoryItem::where('id', $request_item['id']??null)->first();

                                if($this->model->created_from == 'salla::ui'){
                                    $inventory_item = InventoryItem::where('id', $request_item['id']??null)->allCompanies()->first();
                                }

                                if($inventory_item){
                                    $opening_stock = $inventory_item->opening_stock;

                                    if ($inventory_item->opening_stock_value > $request_item['opening_stock_value']) {
                                        $opening_stock -= $inventory_item->opening_stock_value - $request_item['opening_stock_value'];
                                    } elseif ($inventory_item->opening_stock_value < $request_item['opening_stock_value']) {
                                        $opening_stock += $request_item['opening_stock_value'] - $inventory_item->opening_stock_value;
                                    }

                                    // $this->assignBinLocation($inventory_item, $request_item['binlocation_ids'] ?? null);

                                    $inv_item_update_request = [
                                        'company_id' => $this->model->company_id,
                                        'item_id' => $this->model->id,
                                        'opening_stock' => $opening_stock,
                                        'opening_stock_value' => $request_item['opening_stock_value'],
                                        'reorder_level' => $request_item['reorder_level'] ?? 0,
                                        'warehouse_id' => $request_item['warehouse_id'],
                                        'vendor_id' => $request_item['vendor_id'] ?? null,
                                        'reorder_quantity' => $request_item['reorder_quantity'] ?? null,
                                        'bin_location_id' => $request_item['bin_location_id'] ?? null,
                                        'default_warehouse' => $request_item['default_warehouse'],
                                        'sku' => $this->request->sku,
                                        'unit' => $this->request->unit,
                                        'returnable' => $this->request->returnable == 'true' ? 1 : 0,
                                        'barcode' => $this->request->barcode,
                                        'expire_date' => $this->request->expire_date ?? null,
                                        'receive_date' => $this->request->receive_date ?? null,
                                        'production_date' => $this->request->production_date ?? null,
                                        'reorder_type' => isset($request_item['reorder_type']) ? $request_item['reorder_type'] : null,
                                        'reorder_warehouse_id' => isset($request_item['reorder_warehouse_id']) ? $request_item['reorder_warehouse_id'] : null
                                    ];

                                    if($this->model->created_from == 'salla::ui'){
                                        $inv_item_update_request ['created_from'] =  'salla::ui';
                                    }

                                    $this->dispatch(new UpdateInventoryItem($inventory_item, $inv_item_update_request));
                                }

                                $history = History::where('warehouse_id', $request_item['warehouse_id'])
                                    ->where('type_type', 'App\Models\Common\Item')
                                    ->where('item_id', $inv_item_update_request['item_id'])
                                    ->first();

                                $history_request = [
                                    'company_id' => $inv_item_update_request['company_id'],
                                    'user_id' => $user->id,
                                    'item_id' => $inv_item_update_request['item_id'],
                                    'type_id' => $inv_item_update_request['item_id'],
                                    'type_type' => 'App\Models\Common\Item',
                                    'warehouse_id' => $request_item['warehouse_id'],
                                    'quantity' => $request_item['opening_stock'],
                                ];

                                if($this->model->created_from == 'salla::ui'){
                                    $history_request ['created_from'] =  'salla::ui';
                                }

                                if (!$history) {
                                    $this->dispatch(new CreateHistory($history_request));
                                } else {
                                    $this->dispatch(new UpdateHistory($history, $history_request));
                                }

                            } else {

                                $inv_item_create_request = [
                                    'company_id' => $this->model->company_id,
                                    'item_id' => $this->model->id,
                                    'opening_stock' => $request_item['opening_stock_value'],
                                    'opening_stock_value' => $request_item['opening_stock_value'],
                                    'reorder_level' => $request_item['reorder_level'] ?? 0,
                                    'warehouse_id' => $request_item['warehouse_id'],
                                    'vendor_id' => $request_item['vendor_id'] ?? null,
                                    'reorder_quantity' => $request_item['reorder_quantity'] ?? null,
                                    'bin_location_id' => $request_item['bin_location_id'] ?? null ,
                                    'default_warehouse' => $request_item['default_warehouse'],
                                    'sku' => $this->request->sku,
                                    'unit' => $this->request->unit,
                                    'returnable' => $this->request->returnable == 'true' ? 1 : 0,
                                    'barcode' => $this->request->barcode,
                                    'expire_date' => $this->request->expire_date ?? null,
                                    'receive_date' => $this->request->receive_date ?? null,
                                    'production_date' => $this->request->production_date ?? null,
                                    'reorder_type' => isset($request_item['reorder_type']) ? $request_item['reorder_type'] : null,
                                    'reorder_warehouse_id' => isset($request_item['reorder_warehouse_id']) ? $request_item['reorder_warehouse_id'] : null,
                                ];

                                $inventory_item = $this->dispatch(new CreateInventoryItem($inv_item_create_request));

                                $history_request = [
                                    'company_id' => $inv_item_create_request['company_id'],
                                    'user_id' => $user->id,
                                    'item_id' => $this->model->id,
                                    'type_id' => $this->model->id,
                                    'type_type' => 'App\Models\Common\Item',
                                    'warehouse_id' => $request_item['warehouse_id'],
                                    'quantity' => $request_item['opening_stock'],
                                ];

                                if($this->model->created_from == 'salla::ui'){
                                    $history_request ['created_from'] =  'salla::ui';
                                }

                                $this->dispatch(new CreateHistory($history_request));
                            }
                        }
                    } else {
                        $inventory_item = InventoryItem::where('id', $inventory_item_id)->first();

                        if($this->model->created_from == 'salla::ui'){
                            $inventory_item = InventoryItem::where('id', $inventory_item_id)->allCompanies()->first();
                        }

                        if($inventory_item){
                            $history = History::where('warehouse_id', $inventory_item->warehouse_id)
                                ->where('type_type', 'App\Models\Common\Item')
                                ->where('item_id', $inventory_item->item_id)
                                ->delete();

                            $inventory_item->delete();
                        }
                    }
                }
                $inventory_item = InventoryItem::where('item_id', $this->model->id)->first();

                if($this->model->created_from == 'salla::ui'){
                    $inventory_item = InventoryItem::where('item_id', $this->model->id)->allCompanies()->first();
                }

                if (empty($inventory_item)) {

                    foreach ($this->request->items as $request_item) {

                        if ($request_item['default_warehouse'] == 'true') {
                            $request_item['default_warehouse'] = 1;
                        } else if ($request_item['default_warehouse'] == 'false') {
                            $request_item['default_warehouse'] = 0;
                        }

                        $inv_item_create_request = [
                            'company_id' => $this->model->company_id,
                            'item_id' => $this->model->id,
                            'opening_stock' => $request_item['opening_stock'],
                            'opening_stock_value' => $request_item['opening_stock'],
                            'reorder_level' => $request_item['reorder_level'] ?? 0,
                            'warehouse_id' => $request_item['warehouse_id'],
                            'vendor_id' => $request_item['vendor_id'] ?? null,
                            'reorder_quantity' => $request_item['reorder_quantity'] ?? null,
                            'bin_location_id' => $request_item['bin_location_id'] ?? null,
                            'default_warehouse' => $request_item['default_warehouse'],
                            'sku' => $request_item['sku']??$this->request->sku,
                            'unit' => $this->request->unit,
                            'returnable' => $this->request->returnable == 'true' ? 1 : 0,
                            'barcode' => $request_item['barcode']??$this->request->barcode,
                            'expire_date' => $this->request->expire_date ?? null,
                            'receive_date' => $this->request->receive_date ?? null,
                            'production_date' => $this->request->production_date ?? null,
                        ];

                        if($this->model->created_from == 'salla::ui'){
                            $inv_item_create_request ['created_from'] =  'salla::ui';
                        }

                        $inventory_item = $this->dispatch(new CreateInventoryItem($inv_item_create_request));

                        $history_request = [
                            'company_id' => $inv_item_create_request['company_id'],
                            'user_id' => $user->id,
                            'item_id' => $this->model->id,
                            'type_id' => $this->model->id,
                            'type_type' => 'App\Models\Common\Item',
                            'warehouse_id' => $request_item['warehouse_id'],
                            'quantity' => $request_item['opening_stock'],
                        ];

                        if($this->model->created_from == 'salla::ui'){
                            $history_request ['created_from'] =  'salla::ui';
                        }

                        $this->dispatch(new CreateHistory($history_request));

                        $this->assignBinLocation($inventory_item, $request_item['binlocation_ids'] ?? null);
                    }
                }
            } else {
                if($this->model->inventory()->whereHas('batch')->get()->isEmpty()){
                    InventoryItem::where('item_id', $this->model->id)->delete();
                }
            }

            // Update item modifiers
            $this->Dispatch(new UpdateModifiersItem($this->model, $this->request));


        return $this->model;
    });

    }

    /**
     * Determine if this action is applicable.
     *
     * @return void
     */
    public function authorize()
    {
        if (!$relationships = $this->getRelationships()) {
            return;
        }

        if (!$this->request->get('enabled')) {
            $relationships[] = strtolower(trans_choice('general.companies', 1));

            $message = trans('messages.warning.disabled', ['name' => $this->manufacturer->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships()
    {
        $rels = [
            'inventory_manufacturer_items' => 'items',
            'inventory_manufacturer_vendors' => 'vendors',
        ];

        return $this->countRelationships($this->manufacturer, $rels);
    }
    protected function assignBinLocation($model, $binLocation)
    {
        return $binLocation ? $model->binLocations()->sync($binLocation) : $model->binLocations()->detach();
    }
}
