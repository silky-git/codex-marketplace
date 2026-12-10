<?php

namespace Modules\Pos\Http\Resources;

use Modules\Pos\Models\CashRegister;
use Modules\Inventory\Models\Warehouse;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CompositeItems\Models\CompositeItem;
use App\Http\Resources\Setting\Tax as TaxResource;

class ItemsResource extends JsonResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string
     */
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if ($this->modifiers_group->isEmpty()) {
            $has_modifiers = false;
            $modifiers = [];
        } else {
            $has_modifiers = true;
            $modifiers = $this->modifiers_group->unique()->map(function ($group) {
                return [
                    "group_id" => $group->id,
                    "group_name" => $group->name,
                    "modifiers" => $group->modifiers->map(function ($modifier) {
                        return [
                            "id" => $modifier->modifiers->id,
                            "name" => $modifier->modifiers->name,
                            "price" => $modifier->modifiers->price,
                            "sale_price_with_tax" => $modifier->modifiers->sale_price_with_tax,
                            "type" => $modifier->modifiers->type,
                            "quantity" => $modifier->modifiers->quantity,
                            "limit" => $modifier->modifiers->limit,
                            "taxes" => $modifier->modifiers->taxes->map(function ($tax) {
                                return new TaxResource($tax->tax);
                            }),
                        ];
                    })->values()
                ];
            })->collect();
        }
        $components = [];
        $composedItem = CompositeItem::where('item_id', $this->item_id)->where('type', 'prepare_on_demand')->where('track_inventory', 1)->first();
        if (isset($composedItem)) {
            foreach ($composedItem->composite_items as $component) {
                $componentData['item_id'] = $component->item_id;
                $componentData['name'] = $component->item->name;
                $componentData['quantity'] = $component->quantity;
                $componentData['max_quantity'] = $component->quantity;
                $components[] = $componentData;
            }
        }

        $warehouses = collect(user()->warehouses()->pluck('id'))->toArray();

        // $modifiers = json_decode(json_encode($modifiers), FALSE);
        $rtn = [
            'id' => $this->id,
            'item_id' => $this->item_id,
            'name' => $this->name,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'purchase_price' => $this->purchase_price,
            'price' => $this->sale_price,
            'sale_price' => $this->sale_price,
            'sale_price_with_tax' => $this->sale_price_with_tax,
            'sku' => $this->inventory_item_sku ?? $this->sku,
            'unit' => $this->unit,
            'inventory_item_sku' => $this->inventory_item_sku,
            'media' => $this->media,
            'barcode' => $this->inventory()->first()->barcode ?? "",
            'pos_barcode' => $this->pos_barcode,
            'img' => $this->img,
            'taxes' => $this->taxes,
            'tax_ids' => $this->tax_ids,
            'in_stock' => $this->inventory()->whereIn("warehouse_id", $warehouses)->sum('opening_stock') != 0 ?? false,
            'stock_level' => $this->inventory()->whereIn("warehouse_id", $warehouses)->sum('opening_stock') ?? 0,
            'category' => $this->category,
            'ean_upc_barcode' => $this->ean_upc_barcode,
            'has_modifiers' =>  $has_modifiers,
            'modifiers'     =>  $modifiers,
            'item_type' => "item",
            'components' => $components,
            'tax_percentage' => $this->tax_percentage,
            'inclusive_tax_percentage' => $this->inclusive_tax_percentage,
        ];

        $rtn['inventories'] = $this->inventory()->get(["id", "item_id", "company_id", "opening_stock", "sku", "barcode", "opening_stock", "warehouse_id", "reorder_level", "default_warehouse"]);
        $rtn['warehouse_ids'] = $rtn['inventories']->pluck('warehouse_id')->toArray();
        $rtn['warehouse_names'] = collect($rtn['warehouse_ids'])->map(function ($warehouse_id) {
            return optional(Warehouse::find($warehouse_id))->name;
        })->toArray();
        return $rtn;
    }
}
