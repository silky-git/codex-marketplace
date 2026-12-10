<?php

namespace Modules\Inventory\Http\Controllers;

use App\Traits\Uploads;
use App\Models\Common\Item;
use App\Models\Setting\Tax;
use App\Models\Setting\Category;
use App\Abstracts\Http\Controller;
use Modules\Inventory\Models\Variant;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Models\VariantValue;
use Modules\Inventory\Models\ItemGroupItem;
use Modules\Marketplace\Models\MarketplaceCategory;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroup;
use Modules\Inventory\Jobs\ItemGroups\DeleteItemGroup;
use Modules\Inventory\Jobs\ItemGroups\UpdateItemGroup;
use Modules\Inventory\Http\Requests\ItemGroup as Request;
use Modules\Inventory\Jobs\ItemGroups\DuplicateItemGroup;
use Modules\Inventory\Exports\ItemGroups\ItemGroups as Export;
use Modules\Inventory\Imports\ItemGroups\ItemGroups as Import;
use Modules\Inventory\Http\Requests\ItemGroupVariantAdd as VariantAddRequest;
use Modules\Inventory\Models\ModifierGroup;

class ItemGroups extends Controller
{
    use Uploads;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */


     public function index()
     {
         $search = request('search');
         $isFilterCommand = false;
     
         if ($search && !empty(trim($search))) {
             $cleanSearch = trim($search, ' "\'');
             $isFilterCommand = \Illuminate\Support\Str::contains($cleanSearch, ':');
         }
     
         if ($search && !$isFilterCommand) {
     
             $searchTerm = strtolower($cleanSearch);
     
             $query = ItemGroup::query()->with('category');
             
             $query->searchArabic($searchTerm); 
     
             if (request()->has('dropdown') || request()->ajax()) {
                 $item_groups = $query->get();
             } else {
                 $item_groups = $query->paginate((int) request()->get('limit', 25));
             }
     
         } else {
             $item_groups = ItemGroup::with('category')->collect();
         }
     
         return $this->response('inventory::item-groups.index', compact('item_groups'));
     }

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show()
    {
        return redirect()->route('inventory.items.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $companyIsVendor = $this->companyIsVendor();

        $categories = [];
        $marketplaceParentCategories = [];

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');

        $variants = Variant::enabled()->orderBy('name')->pluck('name', 'id');

        $modifiers = ModifierGroup::enabled()->orderBy('name')->pluck('name', 'id');

        $sideItems = Category::orderBy('name')->pluck('name', 'id');

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        if ($companyIsVendor) {
            $marketplaceParentCategories = $this->getMarketplaceParentCategories();
        } else {
            $categories = Category::item()->enabled()->orderBy('name')->take(setting('default.select_limit'))->pluck('name', 'id');
        }
        return view('inventory::item-groups.create', compact(
            'units',
            'categories',
            'taxes',
            'variants',
            'warehouses',
            'marketplaceParentCategories',
            'companyIsVendor',
            'modifiers',
            'sideItems'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateItemGroup($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.item-groups.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.item_groups', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.item-groups.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  ItemGroup  $item_group
     *
     * @return Response
     */
    public function duplicate(ItemGroup $item_group)
    {
        $response = $this->ajaxDispatch(new DuplicateItemGroup($item_group));

        if ($response['success']) {
            $message = trans('messages.success.duplicated', ['type' => trans_choice('inventory::general.item_groups', 1)]);

            flash($message)->success();
        } else {
            flash($response['message'])->error()->important();
        }

        return redirect()->route('inventory.item-groups.index');
    }

    /**
     * Import the specified resource.
     *
     * @param  ImportRequest  $request
     *
     * @return Response
     */
    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new Import, $request, trans_choice('inventory::general.item_groups', 2));

        if ($response['success']) {
            $response['redirect'] = route('inventory.item-groups.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['inventory', 'item-groups']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  ItemGroup  $item_group
     *
     * @return Response
     */
    public function edit(ItemGroup $item_group)
    {
        $companyIsVendor = $this->companyIsVendor();

        $categories = collect([]);
        $marketplaceParentCategories = [];

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');

        $variants = Variant::enabled()->orderBy('name')->pluck('name', 'id');

        $select_variants = $item_group->variants()->get();

        $modifiers = ModifierGroup::enabled()->orderBy('name')->pluck('name', 'id');

        $select_modifiers = $item_group->modifiers()->get();

        $sideItems = Category::orderBy('name')->pluck('name', 'id');

        $select_sideItems = $item_group->sideItems()->get();

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        foreach ($select_variants as $key => $select_variant) {
            $variant_value_ids = $select_variant->values()
                ->where('variant_id', $select_variant->variant_id)
                ->distinct()
                ->pluck('variant_value_id');

            $select_variants[$key]['variant_value_id'] = $variant_value_ids;
        }

        $select_modifiers = $select_modifiers->groupBy('modifier_group_id')
            ->map(function ($modifiers, $modifier_group_id) {
                $select_modifiers['modifier_id'] = $modifier_group_id;
                $select_modifiers['modifier_value_id'] = $modifiers->pluck('modifier_id')->toArray();
                return $select_modifiers;
            });

        $select_modifiers = array_values($select_modifiers->toArray());

        $select_sideItems = $select_sideItems->groupBy('category_id')
            ->map(function ($sideItems, $category_id) {
                $select_sideItems['sideItem_id'] = $category_id;
                $select_sideItems['sideItem_value_id'] = $sideItems->pluck('item_id')->toArray();
                return $select_sideItems;
            });

        $select_sideItems = array_values($select_sideItems->toArray());

        $items = ItemGroupItem::with(['item', 'inventory_item'])->where('item_group_id', $item_group->id)->get();

        foreach ($items as $key => $item) {
            $items[$key]['variant_id'] = $item->variants()->pluck('variant_id');
            $items[$key]['variant_value_id'] = $item->values()->pluck('variant_value_id');
        }

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        if ($companyIsVendor) {
            $marketplaceParentCategories = $this->getMarketplaceParentCategories();
            $marketplaceCategory = $item_group->marketplacaCategory;
            $parentMarketplaceCategory = $marketplaceCategory->parentCategory;
            $subcategories = $this->mapMarketplaceCategories($parentMarketplaceCategory->children);
        } else {
            $categories = Category::item()->enabled()->orderBy('name')->take(setting('default.select_limit'))->pluck('name', 'id');
            $marketplaceParentCategories = [];
            $marketplaceCategory = [];
            $parentMarketplaceCategory = [];
            $subcategories = [];
        }

        return view('inventory::item-groups.edit', compact(
            'units',
            'item_group',
            'categories',
            'taxes',
            'variants',
            'select_variants',
            'items',
            'warehouses',
            'companyIsVendor',
            'marketplaceParentCategories',
            'marketplaceCategory',
            'parentMarketplaceCategory',
            'subcategories',
            'modifiers',
            'select_modifiers',
            'sideItems',
            'select_sideItems'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  ItemGroup  $item_group
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(ItemGroup $item_group, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateItemGroup($item_group, $request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.item-groups.index');

            $message = trans('messages.success.updated', ['type' => $item_group->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.item-groups.edit', $item_group->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Enable the specified resource.
     *
     * @param  ItemGroup $item
     *
     * @return Response
     */
    public function enable(ItemGroup $item_group)
    {
        $response = $this->ajaxDispatch(new UpdateItemGroup($item_group, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $item_group->name]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  ItemGroup $item
     *
     * @return Response
     */
    public function disable(ItemGroup $item_group)
    {
        $response = $this->ajaxDispatch(new UpdateItemGroup($item_group, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $item_group->name]);
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  ItemGroup  $item_group
     *
     * @return Response
     */
    public function destroy(ItemGroup $item_group)
    {
        $response = $this->ajaxDispatch(new DeleteItemGroup($item_group));

        $response['redirect'] = route('inventory.item-groups.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $item_group->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('inventory::general.item_groups', 2));
    }

    public function addVariant(VariantAddRequest $request)
    {
        $variant_row = $request->get('variant_row');

        $variants = Variant::enabled()->orderBy('name')->pluck('name', 'id');

        $html = view('inventory::item-groups.variant', compact('variant_row', 'variants'))->render();

        return response()->json([
            'success' => true,
            'error'   => false,
            'data'    => [],
            'message' => 'null',
            'html'    => $html,
        ]);
    }

    public function addItem(\Illuminate\Http\Request $request)
    {
        $name = $request->get('name');
        $variant_id = $request->get('variant_id');
        $_values = $request->get('values');
        $text_value = $request->get('text_value');

        $variant = Variant::with('values')->where('id', $variant_id)->first();

        $values = [];

        if ($_values) {
            foreach ($variant->values as $value) {
                if (in_array($value->id, $_values)) {
                    $values[] = [
                        'name' => !empty($name) ? $name . ' - ' . $value->name : $value->name,
                        'value' => $value->id
                    ];
                }
            }
        }

        if ($text_value) {
            $values[] = !empty($name) ? $name . ' - ' . $text_value : $text_value;
        }

        return response()->json([
            'data' => $values
        ]);
    }

    public function getVariantValues($variant_id)
    {
        $variant = Variant::with('values')->where('id', $variant_id)->first();
        $values = $variant->values()->get()->map(function ($item) {
            return [
                'label' => $item->name,
                'value' => $item->id
            ];
        });

        return response()->json([
            'variant' => $variant->id,
            'values' => $values,
        ]);
    }

    public function getModifierValues($modifier_id)
    {
        $modifierGroup = ModifierGroup::with('modifiers.modifiers')->where('id', $modifier_id)->first();

        $values = $modifierGroup->modifiers()->get()->map(function ($item) {

            return [
                'label' => $item->modifiers->name,
                'value' => $item->modifiers->id
            ];
        });

        return response()->json([
            'modifier' => $modifierGroup->id,
            'values' => $values,
        ]);
    }

    public function getSideItemValues($sideItem_id)
    {
        $categoryItem = Category::with('items')->where('id', $sideItem_id)->first();

        $values = $categoryItem->items()->get()->map(function ($item) {

            return [
                'label' => $item->name,
                'value' => $item->id
            ];
        });

        return response()->json([
            'sideItem' => $categoryItem->id,
            'values' => $values,
        ]);
    }

    private function companyIsVendor()
    {
        return company()->isVendor();
    }

    private function getMarketplaceParentCategories()
    {
        $categories = MarketplaceCategory::parent()
            ->select('id', 'name')
            ->parent()
            ->get();

        return $this->mapMarketplaceCategories($categories);
    }

    private function mapMarketplaceCategories($categories)
    {
        return $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
            ];
        });
    }
}
