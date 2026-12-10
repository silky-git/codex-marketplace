<?php

namespace Modules\Inventory\Http\Resources\V2;

use App\Models\Setting\Tax;
use App\Models\Setting\Category;
use Modules\Inventory\Models\Warehouse;
use App\Http\Resources\Api\ItemCategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Setting\Tax as TaxResource;
use Modules\Inventory\Http\Resources\ItemTaxResource;
/*
    this for single item resource
*/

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
        $warehouses = collect(user()->warehouses()->pluck('id'))->toArray();

        $rtn = [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'ar_name' => $this->getTranslation('name', 'ar-SA'),
            'category_id' => $this->category_id,
            'description' => $this->description,
            'purchase_price' => $this->purchase_price,
            'sale_price' => $this->sale_price,
            'sale_price_with_tax' => $this->sale_price_with_tax,
            'sku' => $this->inventory_item_sku ?? $this->sku,
            'img' => $this->img,
            'taxes' => $this->getTaxes(),
            'in_stock' => $this->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') != 0 ?? false,
            'stock_level' => $this->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') ?? 0,
            'category' => $this->getCategories(),
            'has_modifiers' =>  $has_modifiers,
            'modifiers'     =>  $modifiers,
            'item_type' => "item",
        ];


        $rtn["units"] = $this->getUnits();


        //track_inventory if inventory not empty then return  true else false
        $rtn['track_inventory'] = $this->inventory()->count() > 0 ? 1 : 0;


        //if rtn returnable if inventory have then return first returnable field value
        $rtn['returnable'] = $this->inventory()->first()->returnable ?? 0;
        $rtn['barcode'] = $this->inventory()->first()->barcode ?? '';

        $rtn['inventories'] = $this->inventory()
            ->when(!empty($request->warehouse_id), function ($query) use ($request) {
                return $query->where('warehouse_id', $request->warehouse_id);
            })
            ->get(["id", "item_id", "company_id", "opening_stock", "sku", "barcode", "opening_stock", "warehouse_id", "default_warehouse", "reorder_level"]);

        $rtn["warehouse_list"] = $this->getWarehouses($request);
        // $rtn['permissions'] = user_permissions()->where('name', 'LIKE', '%inventory-items%')->select('name','display_name')->get();

        return $rtn;
    }


    /* The pre-requested data from Atallah includes sending options with the selected list, 
    *   which should appear as the first element in the array or object. 
    *   These selections may include units, categories, warehouse lists, and taxes for the mobile application.
    *   this resource dedicated mobile application.  
    *   getTaxes() , getCategories(), getUnits(), getWarehouses()
    */


    public function getTaxes()
    {
        $taxes = Tax::get()->map(function ($tax) {
            return [
                "id" => $tax->id,
                "name" => $tax->name,
                "rate" => $tax->rate,
                "type" => $tax->type,
                "enabled" => $tax->enabled,
                "company_id" => $tax->company_id,

            ];
        })->collect();

        //from taxes first should be selected based on item taxes

        if ($this->taxes->isEmpty()) {
            //push default tax
            $taxes->push([
                "id" => null,
                "name" => trans("general.please_select"),
                "rate" => 0,
                "type" => "percentage",
                "enabled" => 1,
                "company_id" => company_id(),
            ]);

            $taxes = $taxes->unique('id')->sortBy("id")->values();
        } else {

            $taxes = $this->taxes->map(function ($tax) {
                return [
                    "id" => $tax->tax->id,
                    "name" => $tax->tax->name,
                    "rate" => $tax->tax->rate,
                    "type" => $tax->tax->type,
                    "enabled" => $tax->tax->enabled,
                    "company_id" => $tax->tax->company_id,
                ];
            })->collect()->merge($taxes)->unique('id')->values();
        }

        return $taxes;
    }

    public function getCategories()
    {

        $category =  Category::item()->get()->map(function ($category) {
            return [
                "id" => $category->id,
                "name" => $category->name,
                "type" => $category->type,
                "enabled" => $category->enabled,
                "company_id" => $category->company_id,
            ];
        })->collect();



        if (empty($this->category_id)) {
            $selected_category = [
                "id" => null,
                "name" => trans("general.please_select"),
                "type" => "item",
                "enabled" => 1,
                "company_id" => company_id(),
            ];
            $category = $category->merge([$selected_category])->unique('id')->sortBy("id")->values();
        } else {
            //push selected category and make as first
            $selected_category = [
                "id" => $this->category_id,
                "name" => $this->category->name,
                "type" => $this->category->type,
                "enabled" => $this->category->enabled,
                "company_id" => $this->category->company_id,
            ];

            $category = $category->prepend($selected_category)->unique('id')->values();
        }

        return $category;
    }

    public function getUnits()
    {
        $units = json_decode(setting('inventory.units'));
        $selected_unit = optional($this->inventory()->first())->unit ?? "";


        //units make array id , name with same value and push first selected unit

        $units = collect($units)->map(function ($unit) use ($selected_unit) {
            return [
                "id" => $unit,
                "name" => trans($unit),
            ];
        })->prepend([
            "id" => !empty($selected_unit) ? $selected_unit :  null,
            "name" => !empty($selected_unit) ? trans($selected_unit) :  trans("general.please_select"),
        ])->unique('id')->values();

        return $units;
    }

    public function getWarehouses($request = null)
    {
        $item_inventories = $this->inventory()
            ->when(!empty($request->warehouse_id), function ($query) use ($request) {
                return $query->where('warehouse_id', $request->warehouse_id);
            })
            ->get(["id", "item_id", "company_id", "opening_stock", "sku", "barcode", "opening_stock", "warehouse_id", "default_warehouse", "reorder_level"]);

        $item_inventories = collect($item_inventories)->map(function ($item_inventory) {
            return [
                "name" => $item_inventory->warehouse->name ?? "",
                "company_id" => $item_inventory->company_id,
                "warehouse_id" => $item_inventory->warehouse_id,
                "default_warehouse" => $item_inventory->default_warehouse,
                "enabled" => $item_inventory->warehouse->enabled ?? 0,
                "selected" => 1,
            ];
        })->values();


        $all_warehouse = Warehouse::get(["id", "name", "enabled", "company_id"])->map(function ($warehouse) {
            return [
                "name" => $warehouse->name ?? "",
                "company_id" => $warehouse->company_id,
                "warehouse_id" => $warehouse->id,
                "default_warehouse" => 0,
                "enabled" => $warehouse->enabled,
                "selected" => 0,
            ];
        })->values();

        $item_inventories = $item_inventories->merge($all_warehouse)->unique('warehouse_id')->sortByDesc("selected")->values();
        return $item_inventories;
    }
}
