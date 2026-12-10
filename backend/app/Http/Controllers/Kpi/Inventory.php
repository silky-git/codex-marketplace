<?php

namespace App\Http\Controllers\Kpi;

use Carbon\Carbon;
use App\Scopes\Company;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Models\Setting\Setting;
use App\Models\Setting\Currency;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Document\DocumentItem;
use App\Models\Document\DocumentTotal;
use Picqer\Barcode\BarcodeGeneratorPNG;
use App\Models\Kpi\Auth\OperatorCompany;
use Modules\Inventory\Models\AdjustmentItem;
use App\Http\Resources\Kpi\AdjustmentResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Inventory\Models\TransferOrderItem;
use App\Http\Resources\Kpi\InvoiceNumberResource;
use App\Http\Resources\Kpi\TransferOrderResource;

class Inventory extends Controller
{
    protected $document_type = ["pos-order"];

    private $star_time = null;
    private $end_time = null;

    private $start_date = null;
    private $end_date = null;

    private $topCategory = null;

    private $category = null;

    private $tenant_id = null;

    public function __construct(Request $request)
    {
        $this->star_time = $request->start_time ?? "00:00:00";
        $this->end_time = $request->end_time ?? "23:59:59";

        $this->start_date = $request->start_date ?? Carbon::now()->startOfMonth()->format("Y-m-d");
        $this->end_date = $request->end_date ?? Carbon::now()->endOfMonth()->format("Y-m-d");

        $this->start_date = Carbon::parse($this->start_date . " " . $this->star_time)->format("Y-m-d H:i:s");
        $this->end_date = Carbon::parse($this->end_date . " " . $this->end_time)->format("Y-m-d H:i:s");

        // Get the category and sub category
        $this->topCategory = $request->has('topCategory') ? $request->topCategory : null;

        // Get the category and sub category
        $this->category = $request->has('category') ? $request->category : null;

        // Get the tenant id
        $this->tenant_id = $request->has('tenant_id') ? $request->tenant_id : null;
    }

    private function filter($query, $company_column = null, $date_column = null)
    {
        $query
            // main category filter
            ->when(!empty($this->topCategory), function ($query) use ($company_column) {
                return $query->join("settings as s", "s.company_id", "=", $company_column)
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $this->topCategory);
            })
            // sub category filter
            ->when(!empty($this->category), function ($query) use ($company_column) {
                return $query->join("settings", "settings.company_id", "=", $company_column)
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $this->category);
            })
            // tenant filter
            ->when(!empty($this->tenant_id), function ($query) use ($company_column) {
                return $query->whereIn($company_column, $this->tenant_id);
            })
            // date filter
            ->when(!empty($date_column), function ($query) use ($date_column) {
                return $query->whereBetween($date_column, [$this->start_date, $this->end_date]);
            });
        // ->whereBetween($date_column, [$this->start_date, $this->end_date]);

        return $query;
    }

    public function index(Request $request)
    {
        $operator_company = operator()->companies()->get(["id"]);

        $operator_company = $operator_company->pluck("id")->toArray();

        //if request location_id is empty set default location_id to operator company
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $this->tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        $inventories = [];

        $adjustments = $this->getAdjustments($request);
        $transfarOrders = $this->getTransfarOrders($request);

        $data = array_merge($adjustments, $transfarOrders);

        $perPage = 10;
        $page = request()->get('page', 1);

        $collection = Collection::make($data);

        $inventories = new LengthAwarePaginator(
            $collection->forPage($page, $perPage),
            $collection->count(),
            $perPage,
            $page,
            [
                'path' => url('/') . '/kpi/inventory/result',
                'pageName' => 'page'
            ]
        );

        $itemsMarketShare = $this->getItemsMarketShare($request);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => null,
            'data' => [
                "inventory_reports" => $inventories,
                "top_items" => $this->getTopItems($request),
                "top_items_by_amount" => $this->getTopItemsByAmount($request),
                "quantity_items" => [
                    'chartOptions' => [
                        'labels' => $itemsMarketShare['labels'] ?? [],
                        'title' => [
                            'text' => 'Highest Quantity Items',
                        ],
                    ],
                    'chartSeries' => $itemsMarketShare['chartSeries']  ?? [],
                ],
                'redirect' => null,
            ]
        ]);
    }

    public function getAdjustments($request)
    {

        $tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        $adjustments = AdjustmentItem::where('company_id', $tenant_id[0])->with('adjustment')->get();

        $resources = AdjustmentResource::collection($adjustments);

        return $resources->response()->getData(true)['data'];
    }


    public function getTransfarOrders($request)
    {

        $tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        $transferOrders = TransferOrderItem::where('company_id', $tenant_id[0])->with('transferOrder')->get();

        $resources = TransferOrderResource::collection($transferOrders);

        return $resources->response()->getData(true)['data'];
    }

    /**
     * Get the top 10 sales items
     *
     * @param Request $request
     *
     * @return Array
     */
    public function getTopItems($request)
    {
        $topItems = DB::table('items')
            ->select('items.*', DB::raw('SUM(document_items.quantity) as total_price_sold'))
            ->join('document_items', 'document_items.item_id', 'items.id')
            ->join('inventory_items', 'inventory_items.item_id', 'items.id')
            ->when(!empty($request->location_id), function ($query) use ($request) {
                return $query->join("inventory_warehouses", "inventory_warehouses.id", "=", "inventory_items.warehouse_id")
                    ->where("inventory_warehouses.id", $request->location_id);
            })
            ->groupBy('items.id')
            ->orderByDesc('total_price_sold');

        $topItems = $this->filter($topItems, "items.company_id", "document_items.created_at")->take(10)->get();

        $top_sales = [];

        if (!empty($topItems)) {
            foreach ($topItems as $value) {


                $name = $value->name;

                if (is_json($value->name)) {
                    if (is_array($name = json_decode($value->name, true))) {
                        $name = $name['en-GB'] ?? array_values($name)[0];
                    }
                }


                $top_sales[$value->sku]["name"] = $name;
                $top_sales[$value->sku]["total_price"] = $value->total_price_sold;
            }
        }

        $names = [];
        foreach ($top_sales as $value) {
            array_push($names, $value["name"] ?? "None");
        }

        $top_items = [];
        foreach ($top_sales as $value) {
            array_push($top_items, $value["total_price"]);
        }


        $result = [
            "current" => [
                "name" => "quantity",
                "data" => $top_items,
                "color" => "#02A0FC",
            ],
            "stores" => $names
        ];

        return $result;
    }


    /**
     * Get the 5 items market share.
     * Response will be ["labels" => [item_name], "chartSeries" => [market_share]]
     * 
     * @param Request $request
     * 
     * @return Array
     */
    public function getItemsMarketShare($request)
    {

        $mostSoldItems = DB::table('items')
            ->select('items.*', DB::raw('ROUND(SUM(inventory_items.opening_stock), 2) as total_quantity_sold'))
            ->join('inventory_items', 'inventory_items.item_id', 'items.id')
            ->when(!empty($request->location_id), function ($query) use ($request) {
                return $query->join("inventory_warehouses", "inventory_warehouses.id", "=", "inventory_items.warehouse_id")
                    ->where("inventory_warehouses.id", $request->location_id);
            })
            ->orderByDesc('total_quantity_sold')
            ->groupBy('items.id');

        $mostSoldItems = $this->filter($mostSoldItems, "items.company_id")->take(5)->get();
        $most_sold = [];

        if (!empty($mostSoldItems)) {
            foreach ($mostSoldItems as $value) {

                $name = $value->name;

                if (is_json($value->name)) {

                    if (is_array($name = json_decode($value->name, true))) {
                        $name = $name['en-GB'] ?? array_values($name)[0];
                    }
                }

                $most_sold[$value->sku]["name"] = $name;
                $most_sold[$value->sku]["total_quantity"] = $value->total_quantity_sold;
            }
        }

        $names = [];
        foreach ($most_sold as $value) {
            if (strlen($value["name"] ?? "") > 20) {
                array_push($names, substr($value["name"], 0, 20));
            } else {
                array_push($names, $value["name"] ?? "None");
            }
        }

        $most_sold_items = [];
        foreach ($most_sold as $value) {
            array_push($most_sold_items, $value["total_quantity"]);
        }

        // pad the array with zeros if the array is not full 5 elements
        if (count($most_sold_items) < 5) {
            $most_sold_items = array_pad($most_sold_items, 5, 0);
        }

        if (count($names) < 5) {
            $names = array_pad($names, 5, "None");
        }
        // dd($names);
        $encoded_names = array_map(function ($name) {
            return mb_convert_encoding($name, "UTF-8", "auto");
        }, $names);

        $result = [
            "labels" => $encoded_names,
            "chartSeries" => $most_sold_items
        ];

        return $result;
    }

    /**
     * Get the top 10 sales items
     *
     * @param Request $request
     *
     * @return Array
     */
    public function getTopItemsByAmount($request)
    {
        $topItems = DB::table('items')
            ->select('items.*', DB::raw('ROUND(SUM(document_items.total), 2) as total_price_sold'))
            ->join('document_items', 'document_items.item_id', 'items.id')
            ->join('inventory_items', 'inventory_items.item_id', 'items.id')
            ->when(!empty($request->location_id), function ($query) use ($request) {
                return $query->join("inventory_warehouses", "inventory_warehouses.id", "=", "inventory_items.warehouse_id")
                    ->where("inventory_warehouses.id", $request->location_id);
            })
            ->groupBy('items.id')
            ->orderByDesc('total_price_sold');

        $topItems = $this->filter($topItems, "items.company_id", "document_items.created_at")->take(10)->get();

        $top_sales = [];

        if (!empty($topItems)) {
            foreach ($topItems as $value) {
                $name = $value->name;

                if (is_json($value->name)) {
                    if (is_array($name = json_decode($value->name, true))) {
                        $name = $name['en-GB'] ?? array_values($name)[0];
                    }
                }

                $top_sales[$value->sku]["name"] = $name;
                $top_sales[$value->sku]["total_price"] = $value->total_price_sold;
            }
        }

        $names = [];
        foreach ($top_sales as $value) {
            array_push($names, $value["name"] ?? "None");
        }

        $top_items = [];
        foreach ($top_sales as $value) {
            array_push($top_items, $value["total_price"]);
        }

        $result = [
            "current" => [
                "name" => "Total",
                "data" => $top_items,
                "color" => "#02A0FC",
            ],
            "stores" => $names
        ];

        return $result;
    }
}
