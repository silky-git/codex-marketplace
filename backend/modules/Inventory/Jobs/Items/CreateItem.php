<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Models\Common\Item;
use App\Models\Common\Company;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Traits\Barcode;
use App\Jobs\Common\CreateItem as CoreCreateItem;
use App\Jobs\Common\IndexDataInElasticsearchEngine;
use App\Models\Setting\Category;
use Modules\Inventory\Jobs\Batches\CreateBatch;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Jobs\Modifiers\CreateModifiersItem;
use Modules\Inventory\Models\InventoryItemBatch;

class CreateItem extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Barcode;

    public function handle(): Item
    {
        \DB::transaction(function () {
            if (is_array($this->request->name)) {
                $name = $this->request->name['en_GB'] ?? $this->request->name['en-GB'] ?? $this->request->name[0] ?? '';
                $this->request->merge(['name' => $name]);
            } elseif (is_string($this->request->name) && json_decode($this->request->name) !== null) {
                $nameArray = json_decode($this->request->name, true);
                $name = $nameArray['en_GB'] ?? $nameArray['en-GB'] ?? $nameArray[0] ?? $this->request->name;
                $this->request->merge(['name' => $name]);
            }


            $categoryHasBatches = Category::find($this->request->category_id)->has_batches ?? false;
            $requestData = $this->request->all();
            $requestData['is_raw_material'] = isset($this->request->is_raw_material) &&
                ($this->request->is_raw_material == 'true' || $this->request->is_raw_material == '1') ? 1 : 0;
            $requestData['is_made_in_saudi'] = isset($this->request->is_made_in_saudi) &&
                ($this->request->is_made_in_saudi == 'true' || $this->request->is_made_in_saudi == '1') ? 1 : 0;
            $requestData['category_has_batches'] = $categoryHasBatches;
            $this->request->replace($requestData);

            $this->model = $this->dispatch(new CoreCreateItem($this->request));

            // check if request has Modifiers if exists create
            if ($this->request->has('modifiers_ids') || $this->request->has('modifiers_group_ids')) {
                $this->dispatch(new CreateModifiersItem($this->request, $this->model));
            }

            if ($this->request->has('track_inventory')) {
                if (empty($this->request->get('track_inventory')) || $this->request->get('track_inventory') == 'false') {
                    return;
                }
            } else {
                if (setting('inventory.track_inventory') == false) {
                    return;
                }
            }

            $user = user();

            if (empty($user)) {
                $company = Company::find($this->model->company_id);
                $user = $company->users()->first();
            }

            // check if request has batch_number if exists create
            if (isset($this->request->batch_number) && $this->request->category_has_batches) {
                $total_opening_stock = 0;
                $total_opening_stock_value = 0;
                    foreach ($this->request->items as $index => $item) {
                    $total_opening_stock += $item['opening_stock'];
                    $total_opening_stock_value += $item['opening_stock'];
                }
                $batchRequest['company_id'] = company_id();
                $batchRequest['number'] = $this->request['batch_number'];
                $batchRequest['sale_price'] = $this->request['sale_price'];
                $batchRequest['purchase_price'] = $this->request['purchase_price'];
                $batchRequest['barcode'] = $this->request['barcode'];
                $batchRequest['total_opening_stock'] = $total_opening_stock;
                $batchRequest['total_opening_stock_value'] = $total_opening_stock_value;

                $batch = $this->dispatch(new CreateBatch($batchRequest));
            }
            foreach ($this->request->items as $item) {
                if ($item['default_warehouse'] == 'true') {
                    $item['default_warehouse'] = 1;
                } else if ($item['default_warehouse'] == 'false') {
                    $item['default_warehouse'] = 0;
                }

                $inventory_item_request = [
                    'company_id' => $this->model->company_id,
                    'item_id' => $this->model->id,
                    'opening_stock' => $item['opening_stock'],
                    'opening_stock_value' => $item['opening_stock'],
                    'reorder_level' => $item['reorder_level'],
                    'warehouse_id' => $item['warehouse_id'],
                    'bin_location_id' => $item['bin_location_id'] ?? null,
                    'default_warehouse' => $item['default_warehouse'],
                    'sku' => $this->request->sku,
                    'unit' => $this->request->unit,
                    'returnable' => $this->request->returnable == 'true' ? 1 : 0,
                    'barcode' => $this->request->barcode,
                    'expire_date' => $this->request->expire_date,
                    'receive_date' => $this->request->receive_date,
                    'production_date' => $this->request->production_date,
                    'batch_id' => isset($batch) ? $batch->id : null,
                    'vendor_id' => isset($item['vendor_id']) ? $item['vendor_id'] : null,
                    'reorder_quantity' => isset($item['reorder_quantity']) ? $item['reorder_quantity'] : null,
                    'reorder_type' => isset($item['reorder_type']) ? $item['reorder_type'] : null,
                    'reorder_warehouse_id' => isset($item['reorder_warehouse_id']) ? $item['reorder_warehouse_id'] : null,
                ];

                if ($this->model->created_from == 'salla::ui') {
                    $inventory_item_request['created_from'] =  'salla::ui';
                }


                $cleaned_inventory_request = $this->cleanInventoryRequest($inventory_item_request);

                try {
                    $this->dispatch(new CreateInventoryItem($cleaned_inventory_request));
                } catch (\Exception $e) {
                    throw $e;
                }

                $history_request = [
                    'company_id' => $this->model->company_id ?? company_id(),
                    'user_id' => $user->id,
                    'item_id' => $this->model->id,
                    'type_id' => $this->model->id,
                    'type_type' => get_class($this->model),
                    'warehouse_id' => $item['warehouse_id'],
                    'quantity' => $item['opening_stock'],
                ];

                $this->dispatch(new CreateHistory($history_request));
            }

            $this->setBarcode($this->model, $this->request->barcode);

            // index the item in elasticsearch engine
            if (env('ELASTICSEARCH_Enabled', false)) {
                $batchIds = $this->model->inventory()->whereNotNull('batch_id')->with('batch')->pluck('batch_id');
                $batchesNumbers = InventoryItemBatch::find($batchIds)->pluck('number')->implode(' ');
                $content = $this->model->name . ' ' . $this->model->sku . ' ' . $batchesNumbers;
                $params = [
                    'index' => $this->model->company_id,
                    'body' => [
                        'id' => $this->model->id,
                        'title' => $this->model->name,
                        'module' => 'item',
                        'content' => $content,
                    ]
                ];
                $this->dispatch(new IndexDataInElasticsearchEngine($params));
            }
        });

        return $this->model;
    }

    private function cleanInventoryRequest($data)
    {
        foreach ($data as $key => $value) {
            if ($key === 'tax_ids') {
                continue;
            }

            if (is_array($value)) {
                $data[$key] = !empty($value) ? $value[0] : null;
            }
        }

        return $data;
    }
}
