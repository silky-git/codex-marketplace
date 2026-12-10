<?php

namespace Modules\Pos\Http\Controllers;

use App\Traits\Modules;
use App\Models\Common\Item;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request as MainRequest;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\InventoryItemBatch;
use Modules\Pos\Services\InventoryIntegration;
use Modules\Pos\Http\Resources\ItemsResource;
use Modules\Pos\Services\PosItemService;
use Modules\Inventory\Jobs\Items\DeleteItem as InventoryDeleteItem;
use Modules\Inventory\Http\Requests\Api\Item as Request;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroup;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\Items\UpdateItem;
use Modules\Inventory\Http\Resources\V2\ProductsResource as ProductsResourceV2;

class Items extends Controller
{
    use Modules;
    protected $posItemService;
    public function __construct(PosItemService $posItemService)
    {
        $this->middleware('permission:read-common-items')->only('index');
        $this->middleware('permission:read-pos-manage-item')->only('index', 'getItemByBarcode');
        $this->middleware('permission:create-pos-manage-item')->only('store');
        $this->middleware('permission:update-pos-manage-item')->only('update');
        $this->middleware('permission:delete-pos-manage-item')->only('destroy');
        $this->posItemService = $posItemService;
    }
    public function index(InventoryIntegration $inventory_integration_service, MainRequest $request): JsonResponse
    {
        $items = Item::select([
            'items.id',
            'items.name',
            'items.category_id',
            'items.sale_price as price',
            'items.sale_price',
            'inventory_items.barcode as barcode',
            'items.purchase_price',
            'items.is_raw_material',
            'items.unit'
        ])
            ->enabled()
            ->rightJoin('inventory_items', function ($join) {
                $join->on('items.id', '=', 'inventory_items.item_id')
                    ->where(function ($query) {
                        $query->whereDate('inventory_items.expire_date', '>', Carbon::now()->toDateString())
                            ->orWhereNull('inventory_items.expire_date');
                    });
            })->when($request->has('location_id') && !empty($request->location_id), function ($query) use ($request) {
                $query->where('inventory_items.warehouse_id', $request->location_id);
            })
            ->when(!empty($request->category_id), function ($query) use ($request) {
                $query->where("category_id", $request->category_id);
            })
            //ignore inventory_items quantity negative stock
            //ignore inventory_items quantity negative stock
            ->when(!setting('inventory.negative_stock'), function ($query) use ($request) {
                $query->where('inventory_items.opening_stock', '>', 0);
            })
            ->when(!empty($request->keyword), function ($query) use ($request) {
                $keyword = $request->keyword;
                $query->where('inventory_items.barcode', 'LIKE', "%{$keyword}%")
                    ->orWhereRaw("
                LOWER(JSON_UNQUOTE(JSON_EXTRACT(items.name, '$'))) COLLATE utf8mb4_general_ci LIKE ?
            ", ['%' . strtolower($keyword) . '%']);
            })
            ->when($inventory_integration_service->integration_is_enabled(), function ($query) use ($inventory_integration_service) {
                $query->withSum([
                    'inventory as stock' => function (Builder $query) use ($inventory_integration_service) {
                        $query->where('warehouse_id', $inventory_integration_service->get_assigned_warehouse()->id);
                    },
                ], 'opening_stock');
            })
            ->where('inventory_items.deleted_at', null)
            ->where("items.is_raw_material", 0)
            ->distinct()
            ->groupBy('items.id')
            ->paginate(25);
        $items = ItemsResource::collection($items)->resource;
        // attach bundles to items array
        $items = $this->posItemService->attachBundlesToItems($items);
        $allowCashierToOverrideSalePrice = setting('pos.general.allow_cashier_to_override_sale_price_in_pos');

        return response()->json(['items' => $items, 'allow_cashier_to_override_sale_price' => $allowCashierToOverrideSalePrice]);
    }
    /**
     * API to get item by barcode
     * @param InventoryIntegration $inventory_integration_service
     * @param MainRequest $request
     *
     * @return JsonResponse
     *
     */
    public function getItemByBarcode(MainRequest $request): JsonResponse
    {
        $barcode = $request->query('barcode');
        $warehouse_id = $request->query('location_id');
        $item = Item::select([
            'items.id',
            'items.name',
            'items.category_id',
            'items.sale_price as price',
            'items.sale_price',
            'inventory_items.barcode',
            'inventory_items.batch_id',
        ])
            ->rightJoin('inventory_items', function ($join) {
                $join->on('items.id', '=', 'inventory_items.item_id')
                    ->where(function ($query) {
                        $query->whereDate('inventory_items.expire_date', '>', Carbon::now()->toDateString())
                            ->orWhereNull('inventory_items.expire_date');
                    });
            })->where('inventory_items.warehouse_id', $warehouse_id)
            ->where('inventory_items.barcode', $barcode)
            ->enabled()
            ->where("items.is_raw_material", 0)
            ->first();
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found or expired'
            ], 404);
        }

        if (isset($item->batch_id)) {
            $batch = InventoryItemBatch::find($item->batch_id);
            $item['sale_price'] = $batch->sale_price;
            $item['purchase_price'] = $batch->purchase_price;
        }
        $item = new ItemsResource($item);
        return response()->json($item);
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if ($request->has('add_variants') == true && $request->get('add_variants') == 'true') {
            $request->merge(['items' => $request->group_items]);
            $response = $this->ajaxDispatch(new CreateItemGroup($request));
        } else {
            $request->merge(['returnable' => "true"]);
            $response = $this->ajaxDispatch(new CreateItem($request));
        }
        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('general.items', 1)]);
            $response["message"] = $message;
            return response()->json($response);
        }
        return response()->json($response, 500);
    }
    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Item $item, Request $request)
    {
        if (empty($item)) {
            return response()->json("Item not found", 403);
        }
        $response = $this->ajaxDispatch(new UpdateItem($item, $request));
        if ($response['success']) {
            $message = trans('messages.success.updated', ['type' => $item->name]);
            $response["message"] = $message;
            $response["data"] = new ItemsResource($item);
            return response()->json($response);
        }

        return response()->json($response, 500);
    }
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Item $item)
    {
        if (empty($item)) {
            return response()->json("Item not found", 403);
        }
        $response = $this->ajaxDispatch(new InventoryDeleteItem($item));
        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $item->name]);
            $response["message"] = $message;
            return response()->json($response);
        }
        return response()->json($response, 500);
    }
}
