<?php

namespace Modules\Inventory\Http\Controllers;

use Exception;
use App\Traits\Modules;
use App\Traits\Currencies;
use App\Models\Common\Item;
use App\Models\Setting\Tax;
use App\Models\Setting\Category;
use App\Models\Setting\Currency;
use App\Abstracts\Http\Controller;
use Modules\Inventory\Models\History;
use Modules\Inventory\Models\Variant;
use Modules\Inventory\Traits\Barcode;
use Modules\Inventory\Models\Warehouse;
use Modules\Salla\Models\SallaAccounting;
use Modules\Warehouse\Models\BinLocation;
use Illuminate\Http\Request as BaseRequest;
use Modules\Inventory\Models\ItemGroupItem;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\Items\UpdateItem;
use Modules\Salla\Models\SallaAccountingItems;
use App\Jobs\Common\UpdateItem as BaseUpdateItem;
use Illuminate\Http\Request as NotificationRequest;
use Modules\Marketplace\Models\MarketplaceCategory;
use Modules\Inventory\Exports\Items\Items as Export;
use Modules\Inventory\Http\Requests\Item as Request;
use Modules\Inventory\Imports\Items\Items as Import;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Models\Common\Contact;
use Modules\Inventory\Jobs\ItemGroups\CreateItemGroup;
use Modules\Inventory\Jobs\Items\DeleteItem as InventoryDeleteItem;
use Modules\Inventory\Exports\Show\Items\Histories as ExportHistories;
use Modules\Inventory\Http\Requests\StoreItemBatchRequest;
use Modules\Inventory\Http\Requests\UpdateItemBatchRequest;
use Modules\Inventory\Jobs\Items\CreateItemBatch;
use Modules\Inventory\Jobs\Items\UpdateItemBatch;
use Modules\Inventory\Models\Item as InventoryItem;
use DB;
use Modules\Inventory\Models\InventoryItemBatch;
use Illuminate\Support\Str;


class Items extends Controller
{
    use Barcode, Currencies, Modules;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'store','import');
    }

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
            $isFilterCommand = Str::contains($cleanSearch, ':');
        }

        $items = null;

        if ($search && !$isFilterCommand) {

            $searchTerm = strtolower($cleanSearch);

            $query = Item::query()->with('category', 'media');

            $query->searchArabic($searchTerm);

            if (request()->has('dropdown') || request()->ajax()) {
                $items = $query->get();
            } else {
                $items = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));
            }

        } else {

            $items = Item::with('category', 'media')->collect();
        }

        $userWarehouses = getUserAllowedWarehouseIds();
        $warehouse_module_enabled = $this->moduleIsEnabled('warehouse');

        return $this->response('inventory::items.index', compact('items', 'warehouse_module_enabled', 'userWarehouses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        // Get all the modifiers that are in the group of modifiers using the intermediate table modifier_modifier
        $modifierss = [];

        $modifiers = ModifierGroup::all();

        foreach ($modifiers as $modifier) {
            $modifierss[] = $modifier->modifiers;
        }


        $companyIsVendor = $this->companyIsVendor();

        $categories = [];
        $marketplaceParentCategories = [];

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');

        $currency = Currency::where('code', setting('default.currency'))->first();

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        $variants = Variant::enabled()->orderBy('name')->pluck('name', 'id');

        $modifiers_groups = ModifierGroup::orderBy('name')->pluck('name', 'id');

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        if ($companyIsVendor) {
            $marketplaceParentCategories = $this->getMarketplaceParentCategories();
        } else {
            $categories = Category::item()->enabled()->orderBy('name')->take(setting('default.select_limit'))->pluck('name', 'id');
        }

        $vendors = Contact::vendor()->get();

        #check if the compose-items module is enabled
        $composeItemsModule = $this->moduleIsEnabled('composite-items');

        // dd($composeItemsModule);

        return view('inventory::items.create', compact(
            'units',
            'categories',
            'currency',
            'warehouses',
            'variants',
            'taxes',
            'companyIsVendor',
            'marketplaceParentCategories',
            'modifiers_groups',
            'vendors',
            'composeItemsModule',
            )
        );
    }

    public function store(Request $request)
    {
        if ($this->companyIsVendor()) {
            $request->merge([
                'enabled' => 2,
                'created_from' => 'vendor:hub'
            ]);
        }

        if ($request->has('add_variants') == true && $request->get('add_variants') == 'true') {
            $request->merge(['items' => $request->group_items]);

            $response = $this->ajaxDispatch(new CreateItemGroup($request));

            if ($response['success']) {
                $response['redirect'] = route('inventory.items.index');
            }
        } else {
            $response = $this->ajaxDispatch(new CreateItem($request));

            $item = $response['data'];

            $this->storeToSalla($item);

            if ($response['success']) {
                $response['redirect'] = route('inventory.items.index');
            }
        }

        if ($response['success']) {

            $message = trans('messages.success.added', ['type' => trans_choice('general.items', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.items.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Item  $item
     *
     * @return Response
     */
    public function edit(Item $item)
    {
        $companyIsVendor = $this->companyIsVendor();

        $categories = collect([]);
        $marketplaceParentCategories = [];

        $binLocations = BinLocation::pluck('code', 'id');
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

        $modifiers_groups = ModifierGroup::enabled()->orderBy('name')->pluck('name', 'id');
        $modifiers_groups_selected = $item->modifiers_group()->enabled()->pluck('modifier_group_id')->unique()->toArray();

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }


        $warehouse_module_enabled = is_module_enabled('warehouse');

        $iventoryHasBatch = $item->inventory()->whereHas('batch')->get();

        $vendors = Contact::vendor()->get();

        if ($companyIsVendor) {
            $marketplaceParentCategories = $this->getMarketplaceParentCategories();
            $marketplaceCategory = $item->marketplacaCategory;
            $parentMarketplaceCategory = $marketplaceCategory?->parentCategory;
            $subcategories = $parentMarketplaceCategory
                ? $this->mapMarketplaceCategories($parentMarketplaceCategory->children)
                : collect();
            return view('inventory::items.edit', compact( 'units', 'categories', 'item', 'inventory_items', 'sku', 'warehouses', 'track_control', 'taxes', 'warehouse_module_enabled', 'binLocations',
            'subcategories', 'companyIsVendor', 'marketplaceParentCategories', 'marketplaceCategory', 'parentMarketplaceCategory', 'subcategories', 'modifiers_groups', 'modifiers_groups_selected', 'iventoryHasBatch', 'vendors') );
        } else {
            $categories = Category::item()->enabled()->orderBy('name')->take(setting('default.select_limit'))->pluck('name', 'id');
        }

        foreach($inventory_items as $inventory_item){
            $binlocations = optional(Warehouse::where('id', $inventory_item->warehouse_id)->first())->binLocations()?->get();
            $inventory_item['binlocations'] = $binlocations?->map(function ($binlocation){
                return [
                    'id' => $binlocation->id,
                    'name' => $binlocation->code,
                ];
            });
        }

        return view('inventory::items.edit', compact(
            'units',
            'categories',
            'item',
            'inventory_items',
            'sku',
            'warehouses',
            'track_control',
            'taxes',
            'companyIsVendor',
            'warehouse_module_enabled',
            'binLocations',
            'modifiers_groups',
            'modifiers_groups_selected',
            'iventoryHasBatch',
            'vendors'
            )
        );

    }

    public function update(Item $item, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateItem($item, $request));

        // store or update this item in salla if is it found in salla or not
        $sallaAccunting = SallaAccountingItems::where('item_id', $item->id)->first();

        if ($response['success']) {

            if(isset($sallaAccunting)){
                // update this item in salla
                $this->updateToSalla($item, $sallaAccunting);
            }else{
                //create this item in salla
                $this->storeToSalla($item);
            }

            if (empty($request->get('track_inventory')) || $request->get('track_inventory') == 'false') {
                $response['redirect'] = route('inventory.items.index');
            } else {
                $response['redirect'] = route('inventory.items.show', $response['data']->id);
            }

            $message = trans('messages.success.updated', ['type' => $item->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.items.edit', $item->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Item $item
     *
     * @return Response
     */
    public function destroy(Item $item)
    {
        $response = $this->ajaxDispatch(new InventoryDeleteItem($item));

        $response['redirect'] = route('inventory.items.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $item->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show(Item $item)
    {
        $item_histories = History::where('item_id', $item->id)->collect();

        $userWarehouses = getUserAllowedWarehouseIds();
        $warehousesStock = InventoryItem::where('item_id',$item->id)
        ->select(['id','opening_stock','opening_stock_value','reorder_level','item_id','warehouse_id'])
        ->with('warehouse:id,name')
        ->whereIn('warehouse_id',$userWarehouses)
        ->collect();

        $batches = InventoryItem::where('item_id', $item->id)
        ->select('batch_id', 'item_id')
        ->whereHas('batch')
        ->with('batch:id,number,sale_price,purchase_price,total_opening_stock,total_opening_stock_value')
        ->groupBy('batch_id')
        ->collect();

        $document_histories = $item_histories->where('type_type', 'App\Models\Document\DocumentItem');

        $total_income = $total_expense = 0;

        foreach ($document_histories as $history) {
            $document_item = $history->document_item;

            if (isset($document_item)){
                if($document_item->type == 'invoice' || $document_item->type == 'pos-order'){
                    $total_income += $this->convertToDefault($document_item->total, $document_item->document->currency_code, $document_item->document->currency_rate);
                } else if ($document_item->type == 'bill') {
                    $total_expense += $this->convertToDefault($document_item->total, $document_item->document->currency_code, $document_item->document->currency_rate);
                }
            }
        }

        $item_histories = History::where('item_id', $item->id)->collect();

        $barcode = $this->getBarcode($item);

        return view('inventory::items.show', compact('item', 'item_histories', 'barcode', 'total_income', 'total_expense','warehousesStock','batches','userWarehouses'));
    }

    /**
     * Enable the specified resource.
     *
     * @param  Item $item
     *
     * @return Response
     */
    public function enable(Item $item)
    {
        $response = $this->ajaxDispatch(new BaseUpdateItem($item, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $item->name]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  Item $item
     *
     * @return Response
     */
    public function disable(Item $item)
    {
        $response = $this->ajaxDispatch(new BaseUpdateItem($item, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $item->name]);
        }

        return response()->json($response);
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
        $response = $this->importExcel(new Import, $request, trans_choice('general.items', 2));

        if ($response['success']) {
            $response['redirect'] = route('inventory.items.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['inventory', 'items']);

            flash($response['message'])->error()->important();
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
        $item_ids = Item::select('id')->pluck('id')->toArray();
        return $this->exportExcel(new Export($item_ids), trans_choice('general.items', 2));
    }

    public function markRead(NotificationRequest $request)
    {
        // $notification = DatabaseNotification::find($request->get('notification_id'));

        // $notification->markAsRead();

        return redirect(route('notifications.index'));
    }

    public function markReadAll()
    {
        // $notifications = DatabaseNotification::where('type', 'Modules\Inventory\Notifications\ItemReorderLevel')->get();

        // foreach ($notifications as $notification) {
        //     $notification->markAsRead();
        // }

        return redirect(route('notifications.index'));
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function exportHistory()
    {
        return $this->exportExcel(new ExportHistories, trans_choice('general.items', 1) . ' ' . trans_choice('inventory::general.histories', 2));
    }


    /**
     * Print the barcode.
     *
     * @param  Item $item
     *
     * @return Response
     */
    public function printBarcode(Item $item)
    {
        $barcode = $this->getBarcode($item);

        $view = view('inventory::partials.print_barcode.print_barcode', compact('item', 'barcode'));

        return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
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

    /**
     * Bulk print the barcode.
     *
     * @param  BaseRequest $request
     *
     * @return Response
     */
    public function bulkPrintBarcode(BaseRequest $request)
    {
        $items = $request->get('items');

        $items = Item::findmany($items);

        $itemsList = [];

        foreach ($items as $item) {

            $itemData = [
                'item' => $item,
                'name' => $item->name,
                'sale_price_with_tax' => $item->sale_price_with_tax,
                'barcode' => $this->getBarcode($item),
            ];

            array_push($itemsList, $itemData);
        }

        return view('inventory::items.bulk-prints', compact('itemsList'));
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Item  $item
     *
     * @return Response
     */
    public function duplicateToSalla(Item $item)
    {
        try{

            $this->storeToSalla($item);

        }catch (Exception $e){
            info($e->getMessage());
            return false;
        }
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Item  $item
     *
     * @return Response
     */
    public function storeToSalla($item)
    {
        try{

            $itemGroupItem = ItemGroupItem::where('item_id', $item->id)->first();

            if($itemGroupItem){
                $itemGroupItem->group()->update([
                    'name' => $item->name
                ]);
            }

            $client = new \GuzzleHttp\Client([
                'headers' => $this->getHeaders()
            ]);

            $quantity = 0;
            $inventoryItems = $item->inventory()->get();

            foreach($inventoryItems as $inventory){
                $quantity += $inventory->opening_stock;
            }

            $body = [
                "name" => $item->name,
                "price"=> $item->sale_price,
                "status"=> "sale",
                "product_type"=> $item->type,
                "quantity"=> $quantity,
                "description"=> $item->description,
                "categories"=> [],
                "min_amount_donating" => 1,
                "max_amount_donating" => 5,
                "sale_price" => $item->sale_price,
                "cost_price" => $item->purchase_price,
                "sale_end" => "",
                "require_shipping" => false,
                "maximum_quantity_per_order" => 0,
                "weight" => 0,
                "weight_type" => $item->unit??"kg",
                "sku" => $item->sku,
                "mpn" => null,
                "gtin" => null,
                "hide_quantity" => false,
                "enable_upload_image" => true,
                "enable_note" => true,
                "pinned" => true,
                "active_advance" => true,
                "subtitle" => $item->name,
                "promotion_title" => "New",
                "metadata_title" => $item->name,
                "metadata_description" => $item->name,
                "brand_id" => "",
                "tags" => [],
                "images" => [
                    [
                        "original" => $item->img,
                        "thumbnail" => $item->img,
                        "alt" => "image",
                        "default" => true,
                        "sort" => 5
                    ]
                ],
                "options" => []
            ];

            $endpoint = 'https://api.salla.dev/admin/v2/products';
            $response = $client->request(
                'POST',
                $endpoint,
                [
                    'json' => $body
                ]
            );

            $response = json_decode($response->getBody()->getContents());

            if($response->success == true){
                SallaAccountingItems::create([
                    'item_id' => $item->id,
                    'salla_id' => $response->data->id
                ]);

                $message = trans('messages.success.added', ['type' => trans_choice('general.items', 1)]);

                flash($message)->success();

                return redirect()->route('inventory.items.index');
            }
        }catch (Exception $e){
            info($e->getMessage());
            return false;
        }
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Item  $item
     * @param  $sallaAccunting
     *
     * @return Response
     */
    public function updateToSalla($item, $sallaAccunting)
    {
        try {

            $itemGroupItem = ItemGroupItem::where('item_id', $item->id)->first();

            if($itemGroupItem){
                $itemGroupItem->group()->update([
                    'name' => $item->name
                ]);
            }

            $client = new \GuzzleHttp\Client([
                'headers' => $this->getHeaders()
            ]);

            $quantity = 0;
            $inventoryItems = $item->inventory()->get();

            foreach($inventoryItems as $inventory){
                $quantity += $inventory->opening_stock;
            }

            $body = [
                "name" => $item->name,
                "price"=> $item->purchase_price,
                "product_type"=> $item->type,
                "description"=> $item->description,
                "categories"=> [],
                "min_amount_donating" => 1,
                "max_amount_donating" => 5,
                "sale_price" => $item->sale_price,
                "cost_price" => $item->purchase_price,
                "sale_end" => "",
                "require_shipping" => false,
                "maximum_quantity_per_order" => 0,
                "weight" => 0,
                "weight_type" => $item->unit??"kg",
                "sku" => $item->sku,
                "mpn" => null,
                "gtin" => null,
                "hide_quantity" => false,
                "enable_upload_image" => true,
                "enable_note" => true,
                "pinned" => true,
                "active_advance" => true,
                "subtitle" => $item->name,
                "promotion_title" => "New",
                "metadata_title" => $item->name,
                "metadata_description" => $item->name,
                "brand_id" => "",
                "tags" => [],
                "images" => [
                    [
                        "original" => $item->img,
                        "thumbnail" => $item->img,
                        "alt" => "image",
                        "default" => true,
                        "sort" => 5
                    ]
                ],
                "options" => []
            ];

            $customized_sku_quantity = json_decode($this->getProductDetails($sallaAccunting), true)['data']['customized_sku_quantity'];

            if(!$customized_sku_quantity){
                $body['quantity'] = $quantity;
            }

            $endpoint = 'https://api.salla.dev/admin/v2/products/'. $sallaAccunting->salla_id;
            $response = $client->request(
                'PUT',
                $endpoint,
                [
                    'json' => $body
                ]
            );

            $response = json_decode($response->getBody()->getContents());

        }catch (Exception $e){
            info($e->getMessage());
            return false;
        }
    }


    public function getProductDetails($sallaAccunting)
    {

        $client = new \GuzzleHttp\Client([
            'headers' => $this->getHeaders()
        ]);

        $endpoint = 'https://api.salla.dev/admin/v2/products/'. $sallaAccunting->salla_id;
        $response = $client->request(
            'GET',
            $endpoint
        );

        $response = $response->getBody()->getContents();

        return $response;
    }

    public function getHeaders()
    {
        $sallaClientId = config('salla.client_id');
        $sallaClientSecretKey = config('salla.client_secret');
        $token = optional(SallaAccounting::where('company_id', company_id())->first())->access_token;

        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer '. $token,
            "key" =>  $sallaClientId,
            "value" => $sallaClientSecretKey
        ];

        return $headers;
    }

    /**
     * Bulk get view of income and expenses account.
     *
     * @param  BaseRequest $request
     *
     * @return Response
     */
    public function bulkIncomeAccount(BaseRequest $request)
    {
        $items = $request->get('items');

        return view('inventory::items.bulk-income-account', compact('items'));
    }

    /**
     * Bulk update income and expenses account.
     *
     * @param  BaseRequest $request
     *
     * @return Response
     */
    public function updateIncomeAccount(BaseRequest $request)
    {
        $items = json_decode($request->items, true);

        $items = Item::findmany($items);

        $response= '';

        foreach($items as $item){
            $response = $this->ajaxDispatch(new UpdateItem($item, $request->except('items','sale_price','purchase_price')));
        }

        if ($response['success']) {
            $response['redirect'] = route('inventory.items.index');
        }

        return response()->json($response);
    }

    /**
     * Create new item batch
     *
     * @param  itemId $id
     *
     * @return Response
     */

    public function createItemBatch($id)  {
        $item = Item::find($id);
        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }
        $warehouses = Warehouse::enabled()->pluck('name', 'id');
        $vendors = Contact::vendor()->get();
        $defaultUnit = $item->inventory()->first()->unit ?? null ;
        return view('inventory::batches.create', compact(
            'item',
            'units',
            'warehouses',
            'vendors',
            'defaultUnit',
            )
        );
    }

    /**
     * Store new item batch
     *
     * @param  itemId $id
     *
     * @return Response
     */

    public function storeItemBatch(StoreItemBatchRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateItemBatch($request));
        $response['redirect'] = route('inventory.items.show', $request->item_id);
        return response()->json($response);
    }

    public function getWarehouseBinlocations($warehouse_id)
    {
        $warehouse = Warehouse::with('binLocations')->where('id', $warehouse_id)->first();

        if ($warehouse) {
            $binLocations = $warehouse->binLocations->map(function ($binlocation) {
                return [
                    'id' => $binlocation->id,
                    'name' => $binlocation->code
                ];
            });

            return response()->json($binLocations);
        } else {
            return response()->json(['message' => 'Warehouse not found'], 404);
        }
    }

    public function editItemBatch($item_id, $batch_id){
        $item = Item::find($item_id);
        $batch = InventoryItemBatch::find($batch_id);

        $inventory_items = InventoryItem::where('batch_id', $batch_id)->get();

        foreach($inventory_items as $inventory_item){
            $binlocations = optional(Warehouse::where('id', $inventory_item->warehouse_id)->first())->binLocations()->get();
            $inventory_item['binlocations'] = $binlocations->map(function ($binlocation){
                return [
                    'id' => $binlocation->id,
                    'name' => $binlocation->code,
                ];
            });
        }

        foreach (json_decode(setting('inventory.units')) as $key => $value) {
            $units[$value] = $value;
        }

        $warehouses = Warehouse::enabled()->pluck('name', 'id');
        $vendors = Contact::vendor()->get();

        $items = Item::whereHas('category', function ($q) {
            return $q->where('has_batches', '1');
        })->take(setting('default.select_limit'))->pluck('name', 'id');

        return view('inventory::batches.edit', compact(
            'item',
            'batch',
            'units',
            'warehouses',
            'vendors',
            'inventory_items',
            'items'
            )
        );
    }

    public function updateItemBatch($batch_id, UpdateItemBatchRequest $request)
    {
        $batch = InventoryItemBatch::find($batch_id);

        $response = $this->ajaxDispatch(new UpdateItemBatch($batch,$request));
        $response['redirect'] = route('inventory.items.show', $request->item_id);

        return response()->json($response);
    }

    public function getItemBatches($itemId){
        $items = [];
        $batches = InventoryItem::where('item_id', $itemId)
        ->select('batch_id')
        ->whereHas('batch')
        ->with('batch:id,number')
        ->groupBy('batch_id')
        ->get();

        foreach ($batches as $batch) {
            $item = InventoryItemBatch::firstWhere('id', $batch->batch_id);

            if (isset($item)) {
                $items[$item->id] = $item->number;
            }
        }

        return response()->json(['batches' => $items]);

    }

     /**
     * Get Item Default Unit
     *
     * @param  itemId $id
     *
     * @return unit
     */

     public function getItemDefaultUnit($id)  {
        $item = Item::find($id);
        $defaultUnit = $item->inventory()->first()->unit ?? null ;
        return response()->json(['defaultUnit'=>$defaultUnit]);
    }
}
