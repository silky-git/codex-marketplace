<?php

namespace App\Http\Controllers\Kpi;

use Carbon\Carbon;
use App\Scopes\Company;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Abstracts\Http\Controller;
use App\Http\Requests\Document\Document;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Document\DocumentItem;
use App\Models\Document\DocumentTotal;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Modules\Inventory\Models\AdjustmentItem;
use App\Http\Resources\Kpi\AdjustmentResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Inventory\Models\TransferOrderItem;
use App\Http\Resources\Kpi\InvoiceNumberResource;
use App\Http\Resources\Kpi\TransferOrderResource;
use App\Models\Document\Document as DocumentDocument;
use App\Models\Setting\Currency;
use App\Models\Setting\Setting;
use App\Models\Kpi\Auth\OperatorCompany;
use Modules\Pos\Models\CashRegister;
use App\Jobs\Auth\NewUser;
use App\Jobs\Common\CreateCompany;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Validator;

class Data extends Controller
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

        return $query;
    }

    public function index(Request $request)
    {

        $operator = operator();

    if (!$operator) {
        return response()->json([
            'status' => false,
            'success' => false,
            'error' => true,
            'message' => 'Unauthenticated. Operator session not found.',
        ], 401);
    }
        $operator_company = operator()->companies()->get(["id"]);

        $operator_company = $operator_company->pluck("id")->toArray();

        //if request location_id is empty set default location_id to operator company
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $this->tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        // **************************** INVOICE NUMBERS BY HOURLY ****************************

        $invoice_numbers = $this->getInvoiceNumbers($request);

        // **************************** TOTAL SALES ****************************

        $total_sales = $this->getTopSale($request) ?? 0;

        // **************************** Vendors Management SALES ****************************

        $vendors = $this->getVendorTable($request);
        $top_sales = $this->TopSale($request);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => null,
            'data' => [
                // "invoice_numbers" => new InvoiceNumberResource($invoice_numbers), // Dashboard
                "invoice_numbers" => $invoice_numbers,
                "total_sales"      => number_format($total_sales, 2, '.', ','), // Dashboard
                "top_sellers" => $this->getTopSellers($request), // Dashboard
                "top_sales" => $top_sales['top_sold_item'], // Dashboard
                "top_sold_item_range" => $top_sales['top_sold_item_range'], // Dashboard
                "top_5_items" => $top_sales['top_5_items'], // Dashboard
                "vendors_management" => $vendors, // Dashboard
                "count_shifts" => $this->getNumberOfShiftByStatus($request), // Dashboard
                "monthly_break_down" => $this->getMonthlyBreakDown($request), // Dashboard
                'redirect' => null,
            ]
        ]);
    }

    /**
     * Dashboard data
     * Get the invoice numbers by hourly
     *
     * @param Request $request
     *
     * @return Array
     */

    public function getInvoiceNumbers($request)
    {
        $query = DB::table('documents')
            ->select(
                DB::raw("COUNT(documents.id) as count"),
                DB::raw("DATE_FORMAT(issued_at, '%Y-%M') as month"),
                "documents.company_id",
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = documents.company_id) as name')
            )
            ->whereNull("documents.deleted_at")
            ->whereIn('documents.type', $this->document_type)
            ->groupBy("month", "documents.company_id");

        $query = $this->filter($query, "documents.company_id", "documents.issued_at");
        $counts = $query->get();

        $store_lines = [];
        $all_dates = [];

        foreach ($counts as $row) {
            $company_id = $row->company_id;
            $month = $row->month;
            $count = $row->count;

            $store_lines[$company_id]['name'] = $row->name;
            $store_lines[$company_id]['data'][$month] = $count;

            $all_dates[] = $month;
        }

        $all_dates = array_unique($all_dates);
        sort($all_dates);

        $colors = ["#021889", "#05D99A", "#CC7914", "#C03744", "#AAB8FE", "#0324CF", "#0DF9B3", "#021DA5", "#5AFBCB"];

        $series = [];
        $color_index = 0;

        foreach ($store_lines as $company_id => $store) {
            $data = [];

            foreach ($all_dates as $month) {
                $data[] = $store['data'][$month] ?? 0;
            }

            $series[] = [
                'name' => $store['name'],
                'data' => $data,
                'color' => $colors[$color_index++] ?? sprintf("#%06x", rand(0, 16777215))
            ];
        }

        return [
            'invoice_numbers' => $series,
            'categories' => $all_dates
        ];
    }



    /**
     * Dashboard data
     * Get the top sales items
     *
     * @param Request $request
     *
     * @return Array
     */
    public function getTopSale($request)
    {
        $total_sales = DB::table('documents')
            ->select(DB::raw('CAST(ROUND(SUM(documents.amount), 0) AS UNSIGNED) as total_sales'))
            ->whereNull("documents.deleted_at")
            ->whereIn('documents.type', $this->document_type)
            ->when(!empty($request->location_id), function ($query) use ($request) {
                $location_id = is_array($request->location_id) ? $request->location_id : [$request->location_id];
                return  $query->join("inventory_document_items", "inventory_document_items.document_id", "=", "documents.id")
                    ->whereIn("inventory_document_items.warehouse_id", $location_id);
            })
            ->whereIn("documents.company_id", $this->tenant_id)
            // ->join("transactions", "transactions.document_id", "=", "documents.id")
            ->groupBy();

        $total_sales = $this->filter($total_sales, "documents.company_id", "documents.issued_at")->first();

        return $total_sales->total_sales ?? 0;
    }

    /**
     * Dashboard data
     * Get the Vendors Management SALES
     *
     * @param Request $request
     *
     * @return Array
     */
    public function getVendorTable($request)
    {

        $vendors = DB::table('companies AS c')
            ->leftJoin('documents AS d', function ($join) {
                $join->on('d.company_id', '=', 'c.id')
                    ->whereNull('d.deleted_at');
            })
            ->leftJoin(DB::raw('(
        SELECT di.document_id,
               SUM(i.purchase_price) AS total_purchase_price,
               SUM(di.quantity) AS total_quantity
        FROM document_items di
        INNER JOIN items i ON di.item_id = i.id
        GROUP BY di.document_id
    ) AS i'), 'd.id', '=', 'i.document_id')
            ->select([
                'c.id AS company_id',
                'c.type',
                'c.enabled',
                'c.is_approved',
                'c.is_featured',
                DB::raw('ROUND(COALESCE(SUM(d.amount), 0), 2) AS total_sales'),
                DB::raw('ROUND(COALESCE(SUM(i.total_purchase_price), 0), 2) AS loss'),
                DB::raw('COUNT(DISTINCT d.id) AS total_invoices'),
                DB::raw('COALESCE(SUM(i.total_quantity), 0) AS total_quantity'),
                DB::raw('ROUND(COALESCE(SUM(d.amount), 0) - COALESCE(SUM(i.total_purchase_price), 0), 2) AS net_profit'),
                DB::raw('CASE WHEN COUNT(DISTINCT d.id) > 0 THEN ROUND(SUM(d.amount) / COUNT(DISTINCT d.id), 2) ELSE 0 END AS upt'),
                DB::raw('CASE WHEN SUM(i.total_quantity) > 0 THEN ROUND(SUM(d.amount) / SUM(i.total_quantity), 2) ELSE 0 END AS asp'),
            ])
            ->whereIn('c.id', $this->tenant_id)


            ->when($request->has('status'), function ($query) use ($request) {
                if ($request->status === 'approved') {
                    return $query->where('c.is_approved', 1);
                }
                elseif ($request->status === 'pending') {
                    return $query->whereIn('c.is_approved', [0, 3]);
                }
                elseif ($request->status === 'rejected') {
                    return $query->where('c.is_approved', 2);
                }
            })


            // IMPORTANT: keep filters in WHERE (same behavior as your old query)
            // ->whereBetween('d.issued_at', [$this->start_date, $this->end_date])
            // ->whereIn('d.type', $this->document_type)
            // top category filter (settings)
            ->when(!empty($this->topCategory), function ($query) {
                return $query->join("settings as s", "s.company_id", "=", "c.id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $this->topCategory);
            })

            // sub category filter (settings)
            ->when(!empty($this->category), function ($query) {
                return $query->join("settings as settings", "settings.company_id", "=", "c.id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $this->category);
            })

             ->when(!empty($this->keyword), function ($query) {
                return $query->join("settings as nsettings", "nsettings.company_id", "=", "c.id")
                    ->where("nsettings.key", "company.name")
                    ->where("nsettings.value", $this->keyword);
            })

            ->groupBy('c.id')
            ->orderBy("c.id", "DESC")
            ->paginate($request->input('per_page', 10));

        $vendors->each(function ($item, $key) {
            $company = DB::table("settings")->where("company_id", $item->company_id);

            $name = clone $company;
            $name = $name->where("key", "company.name")->first();

            $company_category = clone $company;
            $company_category = $company_category->where("key", "company.company_category")->first();

            $item->company_name = $name->value ?? "";
            $item->company_category = $company_category->value ?? "";

            $item->total_sales = number_format((float)$item->total_sales, 2, '.', ',');
            $item->loss = number_format((float)$item->loss, 2, '.', ',');
            $item->net_profit  = number_format((float)$item->net_profit,  2, '.', ',');
            $item->upt = number_format((float)$item->upt, 2, '.', ',');
            $item->total_invoices = number_format((int)$item->total_invoices, 0, '.', ',');
            $item->asp = number_format((float)$item->asp, 2, '.', ',');
            $item->is_featured = (bool)$item->is_featured;

            return $item;
        });

        return $vendors;


        // dd($rtn);




        return $vendors;
    }


    /**
     * Get the top 10 sellers by total sales amount in the selected period and location. The result [total_sales, warehouse_name]
     * Top sellers
     *
     * @param Request $request
     *
     * @return Array
     */
    public function getTopSellers($request)
    {

        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();

        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;

        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $start_date = Carbon::parse($request->start_date)->format("Y-m-d");
        $end_date = Carbon::parse($request->end_date)->format("Y-m-d");

        $last_month_start = Carbon::parse($start_date)->subMonth()->startOfMonth()->format("Y-m-d");
        $last_month_end = Carbon::parse($start_date)->subDay()->format("Y-m-d");


        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";


        $currentMonthAmounts = DB::table('documents as d')
            ->select(
                'd.company_id',
                DB::raw("'current' AS month_label"),
                DB::raw('CAST(ROUND(SUM(d.amount), 0) AS UNSIGNED) AS amount'),
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = d.company_id) as name')
            )
            ->whereBetween('d.issued_at', [$start_date . " " . $star_time, $end_date . " " . $end_time])
            ->whereIn('d.company_id', $request->tenant_id)
            ->whereNull("d.deleted_at")
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "d.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "d.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->where("d.type", $this->document_type)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('transactions as t')
                    ->whereColumn('t.document_id', 'd.id');
            })
            ->groupBy('d.company_id')
            ->limit(10);


        $lastMonthAmounts = DB::table('documents as d')
            ->select(
                'd.company_id',
                DB::raw("'last' AS month_label"),
                DB::raw('CAST(ROUND(SUM(d.amount), 0) AS UNSIGNED) AS amount'),
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = d.company_id) as name')
            )
            ->whereBetween('d.issued_at', [$last_month_start . " " . $star_time, $last_month_end . " " . $end_time])
            // ->whereBetween('d.issued_at', [$last_month_start, $last_month_end])
            ->whereIn('d.company_id', $request->tenant_id)
            //dletedat null
            ->whereNull("d.deleted_at")
            ->where("d.type", $this->document_type)
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "d.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "d.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('transactions as t')
                    ->whereColumn('t.document_id', 'd.id');
            })
            ->groupBy('d.company_id', 'month_label')
            ->limit(10);

        $result = $currentMonthAmounts->union($lastMonthAmounts)->get();

        $top_current = [];
        $top_past = [];

        foreach ($result as $key => $value) {

            if ($value->month_label == "current") {
                $top_current[$value->company_id]["name"] = $value->name;
                $top_current[$value->company_id]["amount"] = $value->amount;
            } else {
                $top_past[$value->company_id]["name"] = $value->name;
                $top_past[$value->company_id]["amount"] = $value->amount;
            }

            // Set amount to 0 if current or past month is not found
            if (!isset($top_current[$value->company_id])) {
                $top_current[$value->company_id]["name"] = $value->name;
                $top_current[$value->company_id]["amount"] = 0;
            }
            if (!isset($top_past[$value->company_id])) {
                $top_past[$value->company_id]["name"] = $value->name;
                $top_past[$value->company_id]["amount"] = 0;
            }
        }

        $names = collect($top_current)->pluck('name')->toArray();

        $result = [
            "current" => [
                "name" => "current",
                "data" => collect($top_current)->pluck('amount')->toArray(),
                "color" => "#02A0FC",
            ],
            "past" => [
                "name" => "past",
                "data" => collect($top_past)->pluck('amount')->toArray(),
                "color" => "#D4D4D4",
            ],

            "stores" => $names
        ];

        return $result;
    }


    //this function is used for to get vandor details with sales
    public function vendor(Request $request)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;

        $documents = DB::table("documents")
            ->select(
                "documents.id",
                DB::raw("FORMAT(SUM(DISTINCT transactions.amount),2) as total_sales"),
                DB::raw("DATE(documents.issued_at) as date"),
                DB::raw("TIME(documents.issued_at) as time"),
                "documents.id as document_id",
                "documents.document_number as order_number",
            )
            ->when(!empty($request->start_date) && !empty($request->end_date), function ($query) use ($request) {
                $star_time = $request->start_time ?? "00:00:00";
                $end_time = $request->end_time ?? "23:59:59";
                $start_date = Carbon::parse($request->start_date . " " . $star_time)->format("Y-m-d H:i:s");
                $end_date = Carbon::parse($request->end_date . " " . $end_time)->format("Y-m-d H:i:s");
                return $query->whereBetween('documents.issued_at', [$start_date, $end_date]);
            })
            // category filter
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings as se", "se.company_id", "=", "documents.id")
                    ->where("se.key", "company.company_category")
                    ->where("se.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                $query->join("settings as s", "s.company_id", "=", "documents.id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->whereNull("documents.deleted_at")
            ->where("documents.type", $this->document_type)
            ->where("documents.company_id", $request->tenant_id)
            // ->where("inventory_document_items.warehouse_id", $request->location_id)
            ->leftJoin("transactions", "transactions.document_id", "=", "documents.id")
            ->leftJoin("inventory_document_items", "inventory_document_items.document_id", "=", "transactions.document_id")
            ->groupBy("transactions.document_id")
            ->paginate(10);


        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Vendor Details',
            'data' => [
                "documents" => $documents,
            ],
            'redirect' => null,
        ]);
    }

    /**
     * Top Sale Report. The top sale items in the selected period
     *
     */
    public function TopSale(Request $request)
    {

        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";
        $rtn = [
            "top_sold_item" => [],
            "top_sold_item_range" => [],
        ];
        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $topSoldItem = DB::table('document_items as di')
            ->join('documents as d', 'di.document_id', '=', 'd.id')
            ->select(
                'di.item_id',
                DB::raw('CONCAT((SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = d.company_id)," - ",di.name) as item_name'),
                DB::raw('SUM(di.quantity) AS quantity'),
                DB::raw('SUM(di.total) AS total')
            )
            ->whereIn('d.company_id', $request->tenant_id)
            ->where('d.type', $this->document_type)
            ->whereNull('d.deleted_at')
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "d.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "d.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->whereBetween('d.issued_at', [$request->start_date . " " . $star_time, $request->end_date . " " . $end_time])
            ->groupBy('di.item_id', 'item_name')
            ->orderByDesc('quantity')
            ->limit(1)
            ->first();


        $qty_range =  DB::table('document_items as di')
            ->join("documents as d", "d.id", "=", "di.document_id")
            ->select(
                DB::raw("DATE_FORMAT(d.issued_at, '%Y-%m-%d') as issued_at"),
                DB::raw("SUM(di.quantity) as quantity"),
                DB::raw("di.item_id"),
                DB::raw('CONCAT((SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = d.company_id)," - ",di.name) as item_name'),
            )
            ->whereBetween('d.issued_at', [$request->start_date . " " . $star_time, $request->end_date . " " . $end_time])
            ->whereNull('d.deleted_at')
            // ->where("di.item_id", $topSoldItem->item_id ?? 0)
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "d.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "d.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->whereIn('d.company_id', $request->tenant_id)
            ->groupBy(DB::raw('DATE_FORMAT(issued_at, "%Y-%m-%d")'), 'di.item_id',)
            ->orderBy('quantity', 'DESC')
            ->limit(5)
            ->get();

        $top_5_items = [];
        $categories = []; // This array will hold the unique issued_at values.

        // Create an array for series data (one series per item).
        foreach ($qty_range as $row) {
            $item = [
                'name' => $row->item_name,
                'data' => [], // This will hold the quantity for each category.
            ];

            // Check if the category already exists in the categories array.
            if (!in_array($row->issued_at, $categories)) {
                $categories[] = $row->issued_at;
            }

            // Add the item's quantity to the respective category.
            foreach ($categories as $category) {
                $quantity = 0;
                if ($row->issued_at === $category) {
                    $quantity = $row->quantity;
                }
                $item['data'][] = $quantity;
            }

            $top_5_items[] = $item;
        }

        // Prepare the data for ApexCharts.
        $data = [
            'categories' => $categories,
            'series' => $top_5_items,
        ];

        // Now, $data contains the data in the required format for ApexCharts.




        $rtn["top_sold_item"] = $topSoldItem;
        $rtn["top_sold_item_range"] = collect($qty_range)->pluck("quantity", "issued_at")->toArray();
        $rtn["top_5_items"] = collect($data)->toArray();
        $rtn["top_5_items"] = collect($data)->toArray();



        return $rtn;

        $top_sold_item = DB::table("document_items")
            ->select(
                "document_items.item_id",
                DB::raw("SUM(document_items.quantity) as quantity"),
                DB::raw("SUM(document_items.total) as total"),
                DB::raw("(SELECT items.name FROM items WHERE items.id = document_items.item_id) as item_name")
            )
            ->join("documents", "documents.id", "=", "document_items.document_id")
            ->join("items", "items.id", "=", "document_items.item_id")

            ->where("documents.type", $this->document_type)
            ->whereNull("documents.deleted_at")
            ->groupBy("document_items.item_id")
            ->orderBy("quantity", "DESC");

        $top_sold_item = $this->filter($top_sold_item, "documents.company_id", "documents.issued_at")->first();

        return $top_sold_item;
    }

    /**
     * Get receipt details
     *
     * @param int Order
     * @return array
     */

    public function getReceipt($order)
    {
        $tentent_ids = operator()->companies()->get(["id"])->pluck("id")->toArray();

        $order = Order::withoutGlobalScopes([Company::class])->whereIn('company_id', $tentent_ids)->find($order);

        if (!$order) {
            return response()->json([
                'status'  => false,
                'success' => false,
                'error'   => true,
                'message' => 'Order not found',
                'data'    => null
            ], 404);
        }
        $company = Setting::withoutGlobalScopes([Company::class])->where('company_id', $order->company_id)->get();
        $company_name = $company->where('key', 'company.name')->value('value');
        $company_logo = $company->where('key', 'company.logo')->value('value');
        $company_phone = $company->where('key', 'company.phone')->value('value');
        $company_tax_number = $company->where('key', 'company.tax_number')->value('value');
        $company_address = $company->where('key', 'company.address')->value('value');
        $company_city = $company->where('key', 'company.city')->value('value');

        $totals = DocumentTotal::withoutGlobalScopes([Company::class])->where('document_id', $order->id)->get();
        $order["totals"] = $totals;
        $order["items"] = DocumentItem::withoutGlobalScopes([Company::class])->where('document_id', $order->id)->get();
        $order["currency"] = Currency::withoutGlobalScopes([Company::class])->where('code', $order->currency_code)->where("company_id", $order->company_id)->first();

        $sub_total = $totals->where('code', 'sub_total')->value('amount');
        $taxes = $totals->where('code', 'tax');
        $discount = $order->totals->where('code', 'discount')->value('amount');

        $total = $order->totals->where('code', 'total')->value('amount');


        $barcode = $this->barcode($order->document_number);

        return response()->json([
            'status'  => true,
            'success' => true,
            'error'   => false,
            'message' => 'Receipt data fetched',
            'data'    => [
                'order'    => $order,
                'barcode'  => $barcode,
                'total'    => $total,
                'discount' => $discount,
                'sub_total'=> $sub_total,
                'taxes'    => $taxes,
                'company'  => [
                    'name'       => $company_name,
                    'phone'      => $company_phone,
                    'address'    => $company_address,
                    'city'       => $company_city,
                    'tax_number' => $company_tax_number,
                    'logo'       => $company_logo
                ]
            ]
        ]);
    }


    private function barcode($code)
    {
        $barcode  = new BarcodeGeneratorPNG();
        $barcode  = base64_encode($barcode->getBarcode($code, $barcode::TYPE_CODE_128, 1, 20));

        return  "data:image/png;base64," . $barcode;
    }

    public function getNumberOfShiftByStatus(Request $request)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";
        $rtn = [
            "top_sold_item" => [],
            "top_sold_item_range" => [],
        ];
        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $number_status = CashRegister::select(
            DB::raw("COUNT(*) as number_of_shift"),
            DB::raw("cash_registers.status")
        )
            ->withoutGlobalScopes([Company::class])
            ->whereIn('cash_registers.company_id', $request->tenant_id)
            ->whereBetween('cash_registers.created_at', [$request->start_date . " " . $star_time, $request->end_date . " " . $end_time])
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "cash_registers.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "cash_registers.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->groupBy('status')
            ->get();

        $number_status->pluck("number_of_shift", "status")->toArray();

        $pieChartData = [];
        if (!empty($number_status)) {
            foreach ($number_status as $status => $numberOfShifts) {
                $pieChartData[] = ['x' => $numberOfShifts["status"], 'y' => $numberOfShifts["number_of_shift"]];
            }
        }

        return $pieChartData;
    }

    public function getMonthlyBreakDown(Request $request)
    {

        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";


        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        // Assuming the Document model is named 'Document'
        $documents = DB::table('settings as s')
            ->join('companies as c', 's.company_id', '=', 'c.id')
            ->leftJoin('documents as d', 'c.id', '=', 'd.company_id')
            ->leftJoin('documents as d2', function ($join) {
                $join->on('d2.order_number', '=', 'd.document_number')
                    ->where('d2.type', '=', 'credit-note')
                    ->whereBetween('d2.issued_at', [$this->start_date, $this->end_date]);
            })
            ->whereIn('s.company_id', $request->tenant_id)
            ->where('s.key', '=', 'company.name')
            ->whereIn('d.status', ['processed', 'paid'])
            ->whereBetween('d.issued_at', [$this->start_date, $this->end_date])
            ->where('d.type', '=', 'pos-order')
            ->when(!empty($request->category), function ($query) use ($request) {
                return $query->join("settings", "settings.company_id", "=", "d.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $request->category);
            })
            ->when(!empty($request->topCategory), function ($query) use ($request) {
                return $query->join("settings as tops", "tops.company_id", "=", "d.company_id")
                    ->where("tops.key", "company.main_company_category")
                    ->where("tops.value", $request->topCategory);
            })
            ->groupBy('c.id', DB::raw('YEAR(d.issued_at)'), DB::raw('MONTH(d.issued_at)'))
            ->select(
                'c.id as company_id',
                's.value as company_name',
                DB::raw('YEAR(d.issued_at) as year'),
                DB::raw('MONTHNAME(d.issued_at) as month'),
                DB::raw('SUM(d.amount) as total_amount'),
                // DB::raw('CAST(ROUND(SUM(d.amount), 0) AS UNSIGNED) as total_amount')
                DB::raw('COALESCE(SUM(CASE WHEN d2.type = "credit-note" THEN d2.amount ELSE 0 END), 0) as refund_amount'),
                DB::raw('SUM(d.amount) - COALESCE(SUM(CASE WHEN d2.type = "credit-note" THEN d2.amount ELSE 0 END), 0) as net_amount')
            )
            ->orderBy('c.id', 'asc')
            ->paginate(250, ['*'], 'mn_page');

        $documents->getCollection()->transform(function ($row) {
            $row->total_amount  = number_format($row->total_amount,  2, '.', ',');
            $row->refund_amount = number_format($row->refund_amount, 2, '.', ',');
            $row->net_amount    = number_format($row->net_amount,    2, '.', ',');
            return $row;
        });

        return $documents;

        // Now $documents will contain the result of the query

    }

    public function getTenantsOnly(Request $request)
{
    if (operator()->operator_role_id == 1) {
        $operator_company = DB::table('companies')->pluck('id')->toArray();
    } else {
        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();
    }

    if (empty($request->tenant_id)) {
        $request->merge(["tenant_id" => $operator_company]);
    }

    $this->tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];



    $vendors = $this->getVendorTable($request);

    $summary_counts = DB::table('companies')
        ->whereIn('id', $operator_company)
        ->selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN type = "vendor" THEN 1 ELSE 0 END) as vendor_count,
            SUM(CASE WHEN type = "business" THEN 1 ELSE 0 END) as business_count
          ')
        ->first();

    return response()->json([
        'status' => true,
        'success' => true,
        'error' => false,
        'message' => 'Tenants KPI Data',
        'data' => [
            'vendors_management' => $vendors,
            'summary' => [
                'total_vendor_merchants' => (int)$summary_counts->total,
                'approved_vendor_merchants' => (int)$summary_counts->approved,
                'pending_vendor_merchants' => (int)($summary_counts->total - $summary_counts->approved),
                'type_counts' => [
                    'vendors' => (int)$summary_counts->vendor_count,
                    'business' => (int)$summary_counts->business_count,
                ]
            ]
        ]
    ]);
}

public function registerTenant(Request $request)
{
    try {
        DB::beginTransaction();

        $validator = Validator::make($request->all(), [
            'company_name'     => 'required|string|max:255',
            'company_email'    => 'required|email|unique:users,email',
            'phone_number'     => 'required|digits:10',
            'address'          => 'required|string',
            'main_category'    => 'required|string',
            'sub_category'     => 'required|string',
            'country'          => 'required|string',
            'city'             => 'required|string',
            'industrial_city'  => 'nullable|string|max:255',
            'user_name'        => 'required|string|max:255',
            'user_email'       => 'required|email|unique:users,email',
            'password'       => 'required|min:8|confirmed',
            'is_featured'      => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $company = dispatch_sync(new CreateCompany([
            'enabled'      => '1',
            'type'         => 'vendor',
            'created_from' => 'kpi-dashboard',
            'created_at'   => \Carbon\Carbon::now(),
            'is_featured'  => $request->boolean('is_featured', false),
        ]));

        $company->is_approved = 1;
        $company->save();

        setting([
            'company.name'                  => $request->company_name,
            'company.email'                 => $request->company_email,
            'company.phone'                 => $request->phone_number,
            'company.address'               => $request->address,
            'company.main_company_category' => $request->main_category,
            'company.company_category'      => $request->sub_category,
            'company.country'               => $request->country,
            'company.city'                  => $request->city,
            'company.industrial_city'       => $request->industrial_city,
        ], $company->id)->save();

        dispatch_sync(new NewUser([
            'name'      => $request->user_name,
            'username'  => $request->user_email,
            'email'     => $request->user_email,
            'password'  => $request->password,
            'companies' => [$company->id],
            'roles'     => [$company->roles()->first()->id],
            'enabled'   => '1',
        ]));

        $operator = operator();
        if ($operator) {
            $operator->companies()->syncWithoutDetaching([$company->id]);
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'success' => true,
            'message' => 'Tenant created and linked to Operator successfully!'
        ]);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


public function updateTenantStatus(Request $request)
{
    $request->validate([
        'company_id' => 'required|exists:companies,id',
        'enabled'     => 'nullable|boolean',
        'is_featured' => 'nullable|boolean',
    ]);

    try {
        DB::beginTransaction();

        $company = \App\Models\Common\Company::find($request->company_id);

        if (!$company) {
            return response()->json(['success' => false, 'message' => 'Company not found'], 404);
        }
        if ($request->has('enabled')) {
        $company->enabled = $request->enabled;
        $company->save();

        if ($company->users && $company->users->count() > 0) {
            foreach ($company->users as $user) {
                if ($user->id == auth()->id()) {
                    continue;
                }
                $user->enabled = $request->enabled;
                $user->save();
            }
        }
        }

        if ($request->has('is_featured')) {
            $company->is_featured = $request->boolean('is_featured');
            $company->save();
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Company and Users updated successfully!'
        ]);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

public function getParentCategories()
{
    $categories = DB::table('marketplace_categories')
        ->select('id', 'name')
        ->whereNull('marketplace_category_id')
        ->whereNull('deleted_at')
        ->get();

    $categories->transform(function ($item) {
        $names = json_decode($item->name, true);
        $item->name = $names['en-GB'] ?? $names['ar-SA'] ?? 'Unknown';
        return $item;
    });

    return response()->json([
        'success' => true,
        'data' => $categories
    ]);
}


public function getMerchantsList(Request $request)
{
    $perPage = $request->input('per_page', 10);

    $merchants = DB::table('companies as c')
        ->where('c.type', 'business')

        ->leftJoin('settings as s_name', function($join) {
            $join->on('s_name.company_id', '=', 'c.id')
                 ->where('s_name.key', '=', 'company.name');
        })

        ->leftJoin('settings as s_email', function($join) {
            $join->on('s_email.company_id', '=', 'c.id')
                 ->where('s_email.key', '=', 'company.email');
        })

        ->leftJoin('documents as d', function($join) {
            $join->on('d.company_id', '=', 'c.id')
                 ->whereNull('d.deleted_at');
        })

        ->select([
            'c.id',
            's_name.value as name',
            's_email.value as email',
            'c.enabled as status',
            DB::raw('COUNT(DISTINCT d.id) as number_of_orders'),
            DB::raw('ROUND(COALESCE(SUM(d.amount), 0), 2) as total_amount_of_orders'),
            DB::raw('0 as number_of_rfqs')
        ])
        ->groupBy('c.id', 's_name.value', 's_email.value', 'c.enabled')
        ->orderBy('c.id', 'DESC')
        ->paginate($perPage);

        $merchants->getCollection()->transform(function ($item) {
            $item->name = $item->name ?? 'Unnamed Merchant';
            $item->email = $item->email ?? 'N/A';
            $item->total_amount_of_orders = number_format((float)$item->total_amount_of_orders, 2, '.', ',');
            $item->status = $item->status ? 'Active' : 'Inactive';
            return $item;
        });

        return response()->json([
            'status' => true,
            'success' => true,
            'data' => [
                'merchants' => $merchants
            ]
        ]);
}


public function approveToSeller(Request $request)
{
    $request->validate([
        'company_id' => 'required|exists:companies,id',
        'is_approved' => 'required|boolean'
    ]);

    try {
        $newStatus = $request->is_approved ? 1 : 2;
        DB::table('companies')
            ->where('id', $request->company_id)
            ->update([
                'type' => 'vendor',
                'enabled' => 1,
                'is_approved' => $newStatus,
            ]);

            $userIds = DB::table('user_companies')
            ->where('company_id', $request->company_id)
            ->pluck('user_id');

            DB::table('users')
            ->whereIn('id', $userIds)
            ->update(['enabled' => 1]);

        return response()->json([
            'status' => true,
            'success' => true,
            'message' => $newStatus == 1 ? 'Approved' : 'Rejected'
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
}
