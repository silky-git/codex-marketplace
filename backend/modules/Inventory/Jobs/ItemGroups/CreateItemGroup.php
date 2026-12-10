<?php

namespace Modules\Inventory\Jobs\ItemGroups;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroupVariant;
use Modules\Inventory\Jobs\Modifiers\CreateModifiersItem;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroupModifier;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroupSideItem;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroupItem;

class CreateItemGroup extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): ItemGroup
    {
        \DB::transaction(function () {
            if (is_array($this->request->name)) {
                $name = $this->request->name['en_GB'] ?? $this->request->name['en-GB'] ?? $this->request->name[0] ?? '';
                $this->request->merge(['name' => $name]);
            }
            $this->model = ItemGroup::create($this->request->all());

            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'items');

                $this->model->attachMedia($media, 'picture');
            }

            // Add item group variant
            if ($this->request->variants) {
                    foreach ($this->request->variants as $index => $variant) {
                    if ($variant['variant_id'] == null) {
                        continue;
                    }

                    $variant_data = [
                        'company_id'        => $this->model->company_id,
                        'item_group_id'     => $this->model->id,
                        'variant_id'        => $variant['variant_id'],
                        'variant_values'    => $variant['variant_values'],
                    ];

                    try {
                        $this->dispatch(new CreateItemGroupVariant($variant_data));
                    } catch (\Exception $e) {
                        throw $e;
                    }
                }
            }

            // Add item group modifiers
            if ($this->request->modifiers) {
                foreach ($this->request->modifiers as $modifier_group_id) {

                    $modifier_data = [
                        'company_id'        => $this->model->company_id,
                        'item_group_id'     => $this->model->id,
                        'modifier_group_id' => $modifier_group_id,
                    ];

                    $this->dispatch(new CreateItemGroupModifier($modifier_data));
                }
            }

            // Add item group modifiers
            if ($this->request->sideItems) {
                foreach ($this->request->sideItems as $sideItem) {
                    $categoryId = $sideItem['sideItem_id'];
                    if ($categoryId == null) {
                        continue;
                    }

                    $items = $sideItem['sideItem_values'];

                    foreach ($items as $item_id) {

                        $sideItem_data = [
                            'company_id'        => $this->model->company_id,
                            'item_group_id'     => $this->model->id,
                            'category_id'       => $categoryId,
                            'item_id'           => $item_id,
                        ];

                        $this->dispatch(new CreateItemGroupSideItem($sideItem_data));
                    }
                }
            }

            // Add Items
            if ($this->request->items) {
                    foreach ($this->request->items as $item_index => $item_data) {
                    $main_request = request();

                    $item_data['company_id']    = $this->model->company_id;
                    $item_data['description']   = $this->request->description;
                    $item_data['category_id']   = $this->request->category_id;
                    $item_data['marketplace_category_id']   = $this->request->marketplace_category_id;
                    $item_data['tax_ids']       = $this->request->tax_ids;

                    if (!isset($item_data['reorder_level'])) {
                        $item_data['reorder_level'] = 0;
                    }

                    if (!isset($item_data['unit'])) {
                        $item_data['unit'] = $this->request->unit;
                    }

                    // This field for Inventory item...
                    $item_data['vendor_id']         = 0;
                    $item_data['track_inventory']   = 1;

                        $item_data['items'] = [[
                        'opening_stock' => $item_data['opening_stock'],
                        'opening_stock_value' => $item_data['opening_stock'],
                        'reorder_level' => $item_data['reorder_level'],
                        'warehouse_id' => $item_data['warehouse_id'],
                        'default_warehouse' => 1,
                        'sku' => $item_data['sku'],
                        'unit' => $item_data['unit'],
                        'barcode' => $item_data['barcode'] ?? '',
                        ]];

                    foreach ($main_request->all() as $key => $value) {
                        $main_request->request->remove($key);
                    }

                    if (isset($item_data['variant_value_id']) && is_array($item_data['variant_value_id'])) {
                        $item_data['variant_value_id'] = $item_data['variant_value_id'][0];
                    }

                    if (isset($item_data['variant_id']) && is_array($item_data['variant_id'])) {
                        $item_data['variant_id'] = $item_data['variant_id'][0];
                    }

                    $item_data = $this->deepCleanArrayData($item_data);
                    $main_request->merge($item_data);

                    try {
                        $item = $this->dispatch(new CreateItem($item_data));
                        if ($this->request->file('picture')) {
                            $item->attachMedia($media, 'picture');
                        }


                        $group_item = [
                            'company_id'    => $this->model->company_id,
                            'item_id'       => $item->item_id,
                            'item_group_id' => $this->model->id,
                        ];

                        $this->dispatch(new CreateItemGroupItem($main_request, $group_item));

                        if ($this->request->modifiers) {
                            $this->request['modifiers_group_ids'] = $this->request->modifiers;
                            $this->dispatch(new CreateModifiersItem($this->request, $item));
                        }
                    } catch (\Exception $e) {
                        throw $e;
                    }
                }
            }
        });

        return $this->model;
    }

    private function deepCleanArrayData($data)
    {
        foreach ($data as $key => $value) {
            $preserved_fields = ['tax_ids', 'items'];
            if (in_array($key, $preserved_fields)) {
                continue;
            }

            if (is_array($value)) {
                $data[$key] = !empty($value) ? $value[0] : null;
            }
        }
        return $data;
    }
}
