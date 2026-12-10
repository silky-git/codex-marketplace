<?php


namespace Modules\Pos\Services;

use Modules\Inventory\Models\Bundle;

class PosItemService
{
    /**
     * Attach Bundles To Items Array
     * @param collection $items
     * @return  $items with bundles attached to it
     */
    public function attachBundlesToItems($items)
    {

        $bundles = Bundle::with(['items'=>function ($builder) use ($items) {
            return $builder->select('items.id','items.name')->withSum('inventory','opening_stock');
         }])
            ->select('id', 'name', 'description', 'price')
            ->get();
        $bundles->filter(function ($bundle) {
            return $bundle->has_stock == "true";
        })->map(function ($bundle) use ($items) {
            $stock_levels = $bundle->items->min('inventory_sum_opening_stock');
            $bundlesArray = [
                'id' => $bundle->id,
                'name' => $bundle->name,
                'description' => $bundle->description,
                'price' => $bundle->price,
                'sale_price' => $bundle->price,
                'items' => $bundle->items,
                'inclusive_tax_percentage'=>0, // inclusive tax not available for bundle
                'item_type' => "bundle",
                'img' => url('/modules/Pos/Resources/assets/img/item-placeholder.png'),
                'has_stock' => $bundle->has_stock,
                'stock_level' => $stock_levels
            ];
            $items->prepend($bundlesArray);
        });
        return $items;
    }
}
