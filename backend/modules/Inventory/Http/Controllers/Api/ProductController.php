<?php

namespace Modules\Inventory\Http\Controllers\Api;

use App\Models\Common\Item;
use Illuminate\Http\Response;
use PHPShopify\InventoryItem;
use App\Abstracts\Http\FormRequest;
use App\Abstracts\Http\ApiController;
use Carbon\Carbon;
use Illuminate\Http\Request as HttpRequest;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\Items\UpdateItem;
use Modules\Inventory\Http\Requests\Api\Item as Request;
use Modules\Inventory\Http\Resources\ProductsResource;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroup;
use Modules\Inventory\Jobs\Items\DeleteItem as InventoryDeleteItem;
use Modules\Pos\Services\PosItemService;
use Modules\Inventory\Http\Resources\V2\ProductsResource as ProductsResourceV2;
use Modules\Pos\Models\CashRegister;

class   ProductController extends ApiController
{

    protected $perPage = 25;
    protected $posItemService;
    public function __construct(PosItemService $posItemService)
    {
        $this->middleware('permission:read-pos-api-products')->only('index', 'show', 'getStockQuantity');
        $this->middleware('permission:create-pos-api-products')->only('store');
        $this->middleware('permission:update-pos-api-products')->only('update');
        $this->middleware('permission:delete-pos-api-products')->only('destroy');
        $this->posItemService = $posItemService;
    }
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(HttpRequest $request)
    {

        // if request warehouse_id is empty then get the default warehouse id
        $shiftOpenWarID = CashRegister::getCurrentOpenWareHouseId();

        if (empty($request->warehouse_id) && !empty($shiftOpenWarID)) {
            $request->merge(['warehouse_id' => $shiftOpenWarID]);
        } elseif (empty($request->warehouse_id)) {
            $warehouses = collect(user()->warehouses()->pluck('id'))->toArray();
            $request->merge(['warehouse_id' => $warehouses]);
        }

        $items = Item::product()->enabled()
            ->when(!empty($request->category_id), function ($query) use ($request) {
                // Filter by category ID
                return $query->where("category_id", $request->category_id);
            })
            ->whereHas('inventory', function ($query) use ($request) {
                // Filter by inventory
                $query->where(function ($query) {
                        return $query->whereDate('expire_date', '>', Carbon::now()->toDateString())
                            ->orWhereNull('expire_date');
                    })->when(!empty($request->warehouse_id), function ($q) use ($request) {
                        // Filter by warehouse ID
                        $warehouse_ids = is_array($request->warehouse_id) ? $request->warehouse_id : [$request->warehouse_id];
                        return $q->whereIn('warehouse_id', $warehouse_ids);
                    })->when(!empty($request->keyword), function ($q) use ($request) {
                        // Filter by keyword in inventory
                        $keyword = $request->keyword;
                        return $q->where("name", "LIKE", "%{$keyword}%")->orWhere('sku', 'like', "%{$keyword}%")->orWhere('barcode', 'like', "%{$keyword}%");
                    })->when(!empty($request->sku), function ($q) use ($request) {
                        // Filter by SKU in inventory
                        $keyword = $request->sku;
                        return $q->where('sku', $keyword)->orWhere('barcode', $keyword);
                    })->when(!setting('inventory.negative_stock'), function ($query) use ($request) {
                        // Ignore inventory items with negative stock
                        return $query->where('opening_stock', '>', 0);
                    });
            })
            ->select(
                'items.id',
                'items.company_id',
                'items.category_id',
                'items.name',
                'items.description',
                'items.sale_price',
                'items.purchase_price'
            )
            ->WithoutTempType();

        // Check if pagination is required default is true
        if ($request->has('all')) {
            $products = $items->get();
        } else {
            $products = $items->paginate($this->perPage);
        }
        $products = ProductsResource::collection($products)->resource;
        if (isset($request->device_type) && $request->device_type == "PWA") {
            $products = $this->posItemService->attachBundlesToItems($products);
        }
        return $this->respond($products, __("Successfully retrieved data!"));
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
            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Item $item)
    {
        if (empty($item)) {
            return $this->respondWithError("Item not found", 403);
        }

        return $this->respond(new ProductsResource($item), __("Data Found..."));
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
            return $this->respondWithError("Item not found", 403);
        }

        $response = $this->ajaxDispatch(new UpdateItem($item, $request));

        if ($response['success']) {
            $message = trans('messages.success.updated', ['type' => $item->name]);
            $response["message"] = $message;


            return $this->respond(new ProductsResourceV2($response));
        }
        return $this->respondWithError($response, 500);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Item $item)
    {
        $response = $this->ajaxDispatch(new InventoryDeleteItem($item));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $item->name]);
            $response["message"] = $message;

            return $this->respondWithMessage($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * retrieve stock quantity counts for a specific item
     * @param HttpRequest $request
     * @param Item $item_id
     * @return Response
     */
    public function getStockQuantity(HttpRequest $request, $item_id)
    {
        $item = Item::find($item_id);

        $data = [];

        if (!$item) {
            return $this->respondWithError("Item not found", 403);
        }

        if ($request['warehouse_id']) {
            $data['stock_quantity'] = $item->inventory()->where('warehouse_id', $request['warehouse_id'])->sum('opening_stock');
        } else {
            $data['stock_quantity'] = $item->inventory()->sum('opening_stock');
        }

        $data['have_stock'] = ($data['stock_quantity'] > 0) ? true : false;

        return $this->respond($data, __("Successfully retrieved data!"));
    }
}
