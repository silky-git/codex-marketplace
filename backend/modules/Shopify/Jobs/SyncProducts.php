<?php

namespace Modules\Shopify\Jobs;

use App\Abstracts\Job;
use App\Jobs\Common\CreateItem;
use App\Jobs\Common\UpdateItem;
use App\Models\Common\Item;
use App\Traits\Modules;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroup;
use Modules\Inventory\Jobs\ItemGroups\UpdateItemGroup;
use Modules\Inventory\Jobs\Variants\CreateVariant;
use Modules\Inventory\Jobs\Variants\CreateVariantValue;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Models\VariantValue;

class SyncProducts extends Job
{
    use Modules;

    protected $item;
    protected $inventory_has;

    /**
     * Create a new job instance.
     *
     * @param  $payment
     * @param  $transaction
     */
    public function __construct($item)
    {
        $this->item = $item;
        $this->inventory_has = $this->moduleIsEnabled('inventory');
    }

    /**
     * Execute the job.
     *
     * @return mixed
     */
    public function handle()
    {
        $model_parameters = [
            'company_id'    => company_id(),
            'name'          => $this->item['title']
        ];

        if ($this->inventory_has) {
            $model = ItemGroup::where($model_parameters)->first();
        } else {
            $model = Item::where($model_parameters)->first();
        }

        if ($model) {
            return $this->update($model);
        } else {
            return $this->create();
        }
    }

    protected function update($model)
    {
        if ($this->inventory_has) {
            $variant = $model->variants()->first();

            $this->checkVariant($variant);

            $variants = [
                'variant_id'        => $variant->variant_id,
                'variant_values'    => $variant->variant_values()->pluck('id')->toArray()
            ];

            foreach ($variants['variant_values'] as $num => $variant) {
                $product_variant = $this->item['variants'][$num] ?? null;

                if (is_null($product_variant)) {
                    continue;
                }

                $items[] = [
                    'name'              => $this->item['title'] . ' (' .  VariantValue::find($variant)->name . ')',
                    'variant_value_id'  => [$variant],
                    'variant_id'        => [$variants['variant_id']],
                    'sku'               => $product_variant['sku'],
                    'sale_price'        => $product_variant['price'],
                    'purchase_price'    => 0,
                    'warehouse_id'      => setting('inventory.default_warehouse'),
                    'opening_stock'     => $product_variant['inventory_quantity'],
                    'reorder_level'     => 1,
                    // 'barcode'           => $product_variant['barcode']
                ];
            }

            return $this->dispatch(new UpdateItemGroup($model, [
                'company_id'    => company_id(),
                'name'          => $this->item['title'],
                'enabled'       => true,
                'variants'      => [$variants],
                'items'         => $items,
                'description'   => $this->item['body_html'],
                'category_id'   => setting('shopify.product_category_id'),
                'unit'          => setting('inventory.default_unit', 'Units'),
            ]));
        } else {
            return $this->dispatch(new UpdateItem($model, [
                'company_id'        => company_id(),
                'name'              => $this->item['title'],
                'description'       => $this->item['body_html'],
                'sale_price'        => 0,
                'purchase_price'    => 0,
                'enabled'           => true,
                'category_id'       => setting('shopify.product_category_id'),
                'created_from'      => source_name('shopify')
            ]));
        }
    }

    protected function create()
    {
        if ($this->inventory_has) {
            $variants = $this->createVariant();

            foreach ($variants['variant_values'] as $num => $variant) {
                $product_variant = $this->item['variants'][$num];

                $items[] = [
                    'name'              => $this->item['title'] . ' (' .  VariantValue::find($variant)->name . ')',
                    'variant_value_id'  => [$variant],
                    'variant_id'        => [$variants['variant_id']],
                    'sku'               => $product_variant['sku'],
                    'sale_price'        => $product_variant['price'],
                    'purchase_price'    => 0,
                    'warehouse_id'      => setting('inventory.default_warehouse'),
                    'opening_stock'     => $product_variant['inventory_quantity'],
                    'reorder_level'     => 1,
                    // 'barcode'           => $product_variant['barcode']
                ];
            }

            return $this->dispatch(new CreateItemGroup([
                'company_id'    => company_id(),
                'name'          => $this->item['title'],
                'enabled'       => true,
                'variants'      => [$variants],
                'items'         => $items,
                'description'   => $this->item['body_html'],
                'category_id'   => setting('shopify.product_category_id'),
                'unit'          => setting('inventory.default_unit', 'Units'),
            ]));
        } else {
            return $this->dispatch(new CreateItem([
                'company_id'        => company_id(),
                'name'              => $this->item['title'],
                'description'       => $this->item['body_html'],
                'sale_price'        => 0,
                'purchase_price'    => 0,
                'enabled'           => true,
                'category_id'       => setting('shopify.product_category_id'),
                'created_from'      => source_name('shopify')
            ]));
        }
    }

    protected function checkVariant($variant)
    {
        $new_count = array_key_last($this->item['variants']);
        $old_count = array_key_last($variant->variant_values()->pluck('id')->toArray());

        if ($new_count > $old_count) {
            while ($new_count == $old_count) {
                $old_count++;

                $this->dispatch(new CreateVariantValue([
                    'company_id'    => company_id(),
                    'variant_id'    => $variant->variant_id,
                    'name'          => $this->item['title'],
                ]));
            }
        }
    }

    protected function createVariant()
    {
        $variant_parameters = [
            'company_id'    => company_id(),
            'name'          => $this->item['title'],
            'enabled'       => true,
            'items'         => null,
        ];

        foreach ($this->item['variants'] as $product_variant) {
            $variant_parameters['items'][] = ['name' => $product_variant['title']];
        }

        $variant = $this->dispatch(new CreateVariant($variant_parameters));

        return [
            'variant_id'        => $variant->id,
            'variant_values'    => $variant->values->pluck('id')->toArray()
        ];
    }
}
