<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\Inventory\Models\Warehouse;
use App\Abstracts\Http\FormRequest as Request;
use App\Models\Setting\Category;

class Item extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $picture = $item = $group = $group_sku = $unit = $barcode = $sale_price = $purchase_price = $expire_date = $production_date ='nullable';
        $request = $this->request->all();

        $company_id = $request['company_id'] ?? company_id();

        if (!empty($request['category_id'])){
            $categoryHasBatch = Category::find($request['category_id'])->has_batches ?? null;
        }else{
            $categoryHasBatch = null;
        }

        // Check if store or update
        if ($this->getMethod() == 'PATCH') {
            $id = $this->item->getAttribute('id');
        } else {
            $id = null;
        }

        if (!empty($request['expire_date']) && !empty($request['production_date'])) {
            $expire_date = 'date|after:production_date';
            $production_date = 'date';
        }

        if (!empty($request['sku'])) {
            $sku_unique = 'unique:inventory_items,NULL,' . $id . ',item_id,company_id,' . $company_id . ',deleted_at,NULL';
        }

        if (!empty($request['barcode'])) {
            $barcode_unique = 'unique:inventory_items,NULL,' . $id . ',item_id,company_id,' . $company_id . ',deleted_at,NULL';
        }

        if ($this->files->get('picture', null)) {
            $picture = 'mimes:' . config('filesystems.mimes') . '|between:0,' . config('filesystems.max_size') * 1024;
        }

        if ($this->request->has('sale_information') && $request['sale_information'] == 'true' && $categoryHasBatch != "1") {
            $sale_price = 'required';
        }

        if ($this->request->has('purchase_information') && $request['purchase_information'] == 'true' && $categoryHasBatch != "1") {
            $purchase_price = 'required';
        }

        $sku = 'nullable|string';
        if ($this->request->has('track_inventory') && $request['track_inventory'] == "true") {
            if ($this->request->has('add_variants') == true && $request['add_variants'] == 'true') {
                $item = $sku = $sale_price = $purchase_price =  'nullable';
                $group = 'required';
                $group_sku = 'required|string|unique:inventory_items,NULL,,item_id,company_id,' . $company_id . ',deleted_at,NULL';
            } else {
                $sku = 'required|string';
                $item = 'required';
            }
            $unit = 'required|string';
        }

        if (isset($sku_unique)) {
            $sku = $sku . '|' . $sku_unique;
        }

        $inventory_tab = 'nullable';
        $price_tab = 'nullable';
        $varint_tab = 'nullable';

        if ($group == 'required') {
            if (!isset($request['group_items'])){
                $varint_tab = 'required';
            }else{
                $group_items = $request['group_items'];
                if ($group_items) {
                    foreach ($group_items as $group_item) {
                        if (!isset($group_item['name']) || !isset($group_item['opening_stock']) || empty($group_item['warehouse_id'])) {
                            $inventory_tab = 'required';
                        }
                        if (
                            !isset($group_item['name']) || !isset($group_item['sku']) ||
                            !isset($group_item['sale_price']) || !isset($group_item['purchase_price'])
                        ) {
                            $price_tab = 'required';
                        }
                    }
                } else {
                    $inventory_tab = 'required';
                    $price_tab = 'required';
                }
        }
        }

        if (setting('inventory.barcode_type') == 2) {
            $barcode = 'nullable|min:12|max:12';
        }
        if (isset($barcode_unique)) {
            $barcode = $barcode . '|' . $barcode_unique;
        }

        $isCompanyVendor = company()->isVendor();
        return [
            'name' => 'required',
            'sku' => $sku,
            'sale_price' => $sale_price . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'purchase_price' => $purchase_price . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'unit' => $unit,
            'barcode' => $barcode,
            'tax_ids' => 'bail|nullable|array|taxes',
            'category_id' => 'nullable|integer',
            'enabled' => 'integer|boolean',
            'group_items.*.name' => $group . '|string',
            'group_items.*.sku' => $group_sku,
            'group_items.*.sale_price' => $group . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'group_items.*.purchase_price' => $group . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'group_items.*.opening_stock' => $group . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'group_items.*.reorder_level' => 'nullable|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'group_items.*.warehouse_id' => [$group, 'required', 'integer'],
            'group_items.*.barcode' => $barcode,
            'items.*.opening_stock' => $item . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'items.*.reorder_level' => 'nullable|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'items.*.warehouse_id' => ['required', 'integer', 'exists:inventory_warehouses,id,deleted_at,NULL'],
            'picture' => $picture,
            'inventory_tab' => $inventory_tab,
            'price_tab' => $price_tab,
            'parent_category_id' => [Rule::requiredIf($isCompanyVendor), 'integer', 'exists:marketplace_categories,id'],
            'marketplace_category_id' => [Rule::requiredIf($isCompanyVendor), 'integer', 'exists:marketplace_categories,id'],
            'varint_tab' => $varint_tab,
            'batch_number' => 'unique:inventory_item_batches,number',
            'expire_date' => $expire_date,
            'production_date' => $production_date,
            'is_raw_material' => 'nullable',
            'is_made_in_saudi' => 'nullable',
            // 'modifiers_ids' => [
            //     "nullable",
            //     "array",
            //     Rule::exists('inventory_modifier_modifiers', 'modifier_id')->where(function ($query) {
            //         $query->whereIn('modifier_group_id', $this->input('modifiers_ids'));
            //     }),
            // ],


        ];
    }

    public function messages()
    {
        // max = The barcode must not be greater than 12 characters.
        // min = The barcode must be at least 12 characters.
        return [
            'inventory_tab.required' => trans('inventory::general.required_fields', ['attribute' => mb_strtolower(trans('inventory::general.name'))]),
            'price_tab.required' => trans('inventory::general.required_fields', ['attribute' => mb_strtolower(trans('inventory::items.general_information'))]),
            'items.*.opening_stock.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('inventory::general.stock'))]),
            'items.*.warehouse_id.required' => trans('validation.required', ['attribute' => mb_strtolower(trans_choice('inventory::general.warehouses', 1))]),
            'group_items.*.name.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('general.name'))]),
            'group_items.*.sku.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('inventory::general.sku'))]),
            'group_items.*.sale_price.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('items.sales_price'))]),
            'group_items.*.purchase_price.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('items.purchase_price'))]),
            'group_items.*.opening_stock.required' => trans('validation.required', ['attribute' => mb_strtolower(trans('inventory::general.stock'))]),
            'group_items.*.warehouse_id.required' => trans('validation.required', ['attribute' => mb_strtolower(trans_choice('inventory::general.warehouses', 1))]),
            'group_items.*.barcode.min' => trans('validation.min.numeric', ['attribute' => mb_strtolower(trans('inventory::general.barcode')), 'min' => '12']),
            'group_items.*.barcode.max' => trans('validation.min.numeric', ['attribute' => mb_strtolower(trans('inventory::general.barcode')), 'max' => '12']),
            'expire_date.after' => trans('inventory::general.expired_after_production_date'),
        ];
    }


    public function getWarehouseList()
    {
        return Warehouse::enabled()->pluck("id")->toArray();
    }
    public function attributes()   {
        return [
            'parent_category_id' => trans_choice('general.main_categories', 1),
            'marketplace_category_id' => trans_choice('general.sub_categories', 1)
        ];
    }
}
