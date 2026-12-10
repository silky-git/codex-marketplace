<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Response;
use Modules\Warehouse\Http\Requests\BinLocationInventoryItemsRequest;
use Modules\Warehouse\Http\Requests\BinLocationRequest;
use Modules\Warehouse\Jobs\BinLocationInventoryItems\UpdateBinLocationInventoryItems;
use App\Models\Common\Item;
use App\Models\Setting\Tax;
use App\Models\Setting\Category;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Models\BinLocation;
use Modules\Warehouse\Models\BinLocationInventoryItems as ModelsBinLocationInventoryItems;

class BinLocationInventoryItems extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function show(Item $item)
    {
        $categories = Category::item()->enabled()->orderBy('name')->take(setting('default.select_limit'))->pluck('name', 'id');

        $binLocations = BinLocation::select('code', 'id', 'warehouse_id')->get();
        if ($item->category && !$categories->has($item->category_id)) {
            $categories->put($item->category->id, $item->category->name);
        }

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        $inventory_items = $item->inventory()->get();

        $sku = null;

        if (!empty($inventory_items[0])) {
            $sku = $inventory_items[0]->sku;
        }

        $track_control = !empty($inventory_items[0]) ? true : false;

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        $active_bins_items = ModelsBinLocationInventoryItems::where('company_id', company_id())
            ->where('inventory_item_id', $item->id)
            ->select('id', 'bin_location_id')
            ->bins()
            ->get();

        return view('warehouse::binLocations.items.update', compact('units', 'binLocations', 'categories', 'item', 'inventory_items', 'sku', 'warehouses', 'track_control', 'taxes', 'active_bins_items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param BinLocationRequest $request
     * @return Response
     */
    public function update(BinLocationInventoryItemsRequest $request)
    {

        $response = $this->ajaxDispatch(new UpdateBinLocationInventoryItems($request));

        if ($response['success'] && $response['data']['success']) {
            $response['redirect'] = route('inventory.items.show', $request->inventory_item_id);
            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::binLocations.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = back();

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
}
