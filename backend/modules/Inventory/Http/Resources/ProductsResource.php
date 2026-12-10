<?php

namespace Modules\Inventory\Http\Resources;

use App\Http\Resources\Api\ItemCategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Setting\Tax as TaxResource;
use App\Models\Common\Item;
use App\Plugins\Itba\ItbaService;
use Modules\CustomFields\Models\Field;
use Modules\CustomFields\Models\FieldValue;

class ProductsResource extends JsonResource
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
        $rtn = [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'ar_name' => $this->getTranslation('name', 'ar-SA'),
            'is_item_group' => false,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'purchase_price' => $this->purchase_price,
            'sale_price' => $this->sale_price,
            'sale_price_with_tax' => $this->sale_price_with_tax,
            'sku' => $this->inventory_item_sku ?? $this->sku,
            'img' => $this->img,
            'taxes' => ItemTaxResource::collection($this->taxes),
            'in_stock' => $this->inventory()->sum('opening_stock') != 0 ?? false,
            'stock_level' => $this->inventory()->sum('opening_stock') ?? 0,
            'category' => new ItemCategoryResource($this->category),
            'has_modifiers' =>  $has_modifiers,
            'modifiers'     =>  $modifiers,
            'item_type' => "item",
            'tax_percentage' => $this->tax_percentage,
            'inclusive_tax_percentage' => $this->inclusive_tax_percentage,
            'allow_cashier_to_override_sale_price' => setting('pos.general.allow_cashier_to_override_sale_price_in_pos'),
        ];

        $rtn["unit"] = optional($this->inventory()->first())->unit ?? "";

        //track_inventory if inventory not empty then return  true else false
        $rtn['track_inventory'] = $this->inventory()->count() > 0 ? 1 : 0;


        //if rtn returnable if inventory have then return first returnable field value
        $rtn['returnable'] = $this->inventory()->first()->returnable ?? 0;
        $rtn['barcode'] = $this->inventory()->first()->barcode ?? '';

        $rtn['inventories'] = $this->inventory()
            ->when(!empty($request->warehouse_id), function ($query) use ($request) {
                return $query->where('warehouse_id', $request->warehouse_id);
            })
            ->get(["id", "item_id", "company_id", "opening_stock", "sku", "barcode", "opening_stock", "warehouse_id", "default_warehouse"]);
        // $rtn['permissions'] = user_permissions()->where('name', 'LIKE', '%inventory-items%')->select('name','display_name')->get();

        if (setting('itba_service_enabled')) {
            $itbaService =  new ItbaService();
            $itbaData = $itbaService->getProductCustomFields($this->id);
            $rtn = array_merge($rtn, $itbaData);
        }

        return $rtn;
    }
}
