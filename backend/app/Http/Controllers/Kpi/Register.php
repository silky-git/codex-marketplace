<?php

namespace App\Http\Controllers\Kpi;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Abstracts\Http\Controller;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Modules\Pos\Models\CashRegister;
use App\View\Components\Form\Group\Select;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\Kpi\CashRegisterTableResource;

class Register extends Controller
{
    protected $document_type = ["pos-order", "invoice"];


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
    }

    public function index(Request $request)
    {
        $operator_company = operator()->companies()->get(["id"]);

        //check date format is valid using carbon

        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";

        $start_date = $request->start_date ?? Carbon::now()->startOfMonth()->format("Y-m-d");
        $end_date = $request->end_date ?? Carbon::now()->endOfMonth()->format("Y-m-d");

        $start_date = Carbon::parse($start_date . " " . $star_time)->format("Y-m-d H:i:s");
        $end_date = Carbon::parse($end_date . " " . $end_time)->format("Y-m-d H:i:s");


        $operator_company = $operator_company->pluck("id")->toArray();

        //if request location_id is empty set default location_id to operator company
        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];
        // dd($this->getCashRegisterTable($request, $start_date, $end_date));
        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => null,
            'data' => [
                "cash_register" => $this->cash_register($request, $start_date, $end_date),
                "cash_register_table" => $this->getCashRegisterTable($request, $start_date, $end_date),
            ],
            'redirect' => null,
        ]);
    }


    /**
     * Get the current cash register open and close count of the company based on the location
     * 
     */
    public function getCashRegisterStatus($request, $start_date = null, $end_date = null)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $period = $request->has('shiftPeriod') ? $request->shiftPeriod : null;

        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $period = $request->has('shiftPeriod') ? $request->shiftPeriod : null;
        $tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        $cash_register_status = DB::table('cash_register_transactions as crt')
            ->selectRaw('COUNT(crt.id) as cash_register')
            ->addSelect('cr.status')
            ->leftJoin('documents as d', 'crt.document_id', '=', 'd.id')
            ->leftJoin('transactions as t', 'crt.transaction_id', '=', 't.id')
            ->leftJoin('cash_registers as cr', 'crt.cash_registers_id', '=', 'cr.id')
            ->whereBetween('cash_register.created_at', [$this->start_date, $this->end_date])
            ->where("d.type", "=", "pos-order")
            ->whereIn("crt.type",  ["income", "expense"])
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "cr.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "cr.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->when(!empty($period), function ($query) use ($period) {
                $start = "00:00:00";
                $end = "12:00:00";
                if ($period == "Evening") {
                    $start = "12:00:01";
                    $end = "23:59:59";
                }
                return $query->whereRaw("TIME(cash_register.created_at) BETWEEN ? AND ?", [$start, $end]);
            })
            ->whereIn("cr.company_id", $tenant_id)
            ->groupBy('cr.status')
            ->get();


        return $cash_register_status;
    }


    /**
     * Get the total sales sum based on the cash_register status [open, close] of the company based on the location and type [income]
     * 
     */
    public function getCashRegisterTotals($request, $start_date = null, $end_date = null)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $period = $request->has('shiftPeriod') ? $request->shiftPeriod : null;
        $tenant_id = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];

        $cash_register_totals = DB::table('cash_register_transactions as crt')
            ->selectRaw('SUM(CASE WHEN crt.type = "Income" THEN crt.amount ELSE 0 END) AS total_income')
            ->selectRaw('SUM(CASE WHEN crt.type = "Expense" THEN crt.amount ELSE 0 END) AS total_expense')
            ->selectRaw('CAST(ROUND(SUM(CASE WHEN crt.type = "Income" THEN crt.amount ELSE 0 END) - SUM(CASE WHEN crt.type = "Expense" THEN crt.amount ELSE 0 END), 0) AS UNSIGNED) AS Total')
            ->addSelect('cr.status')
            ->leftJoin('documents as d', 'crt.document_id', '=', 'd.id')
            ->leftJoin('transactions as t', 'crt.transaction_id', '=', 't.id')
            ->leftJoin('cash_registers as cr', 'crt.cash_registers_id', '=', 'cr.id')
            ->whereBetween('cr.created_at', [$this->start_date, $this->end_date])
            ->where("d.type", "=", "pos-order")
            ->whereIn("crt.type",  ["income", "expense"])
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "cr.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "cr.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->when(!empty($period), function ($query) use ($period) {
                $start = "00:00:00";
                $end = "12:00:00";
                if ($period == "Evening") {
                    $start = "12:00:01";
                    $end = "23:59:59";
                }
                return $query->whereRaw("TIME(cr.created_at) BETWEEN ? AND ?", [$start, $end]);
            })
            ->whereIn("cr.company_id", $tenant_id)
            ->groupBy('cr.status')
            ->get();


        return $cash_register_totals;
    }

    public function cash_register($request, $start_date = null, $end_date = null)
    {
        $cash_register_totals = $this->getCashRegisterTotals($request, $start_date, $end_date);
        $cash_register_status = $this->getNumberOfShiftByStatus($request, $start_date, $end_date);
        // cash_register_status count group by status


        $cash_register_totals = $cash_register_totals->mapWithKeys(function ($item) {
            return [$item->status => $item->Total];
        });


        $cash_register = [
            "open" => [
                "count" => collect($cash_register_status)->where("status", "open")->first()->number_of_shift ?? 0,
                "totals" => number_format($cash_register_totals->get("open") ?? 0, 2),
            ],
            "close" => [
                "count" => collect($cash_register_status)->where("status", "close")->first()->number_of_shift ?? 0,
                "totals" => number_format($cash_register_totals->get("close") ?? 0, 2),
            ],
        ];

        return $cash_register;
    }


    /**
     * Get the cash register table with information [company name, user name, status, total amount, start register date, end register date]
     * 
     */
    public function getCashRegisterTable($request, $start_date = null, $end_date = null)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $period = $request->has('shiftPeriod') ? $request->shiftPeriod : null;

        $tenantIds = is_array($request->tenant_id) ? $request->tenant_id : [$request->tenant_id];


        $cash_register_table = DB::table('cash_register_transactions as crt')
            ->selectRaw('SUM(CASE WHEN crt.type = "Income" THEN crt.amount ELSE 0 END) AS total_income')
            ->selectRaw('SUM(CASE WHEN crt.type = "Expense" THEN crt.amount ELSE 0 END) AS change_total')
            ->selectRaw('CAST(ROUND(SUM(CASE WHEN crt.type = "Income" THEN crt.amount ELSE 0 END) - SUM(CASE WHEN crt.type = "Expense" THEN crt.amount ELSE 0 END), 0) AS UNSIGNED) AS total')
            ->addSelect(
                'cr.status',
                'cr.user_id',
                'us.name as user_name',
                'cr.created_at as start_date',
                'cr.closed_at as end_date',
                'cr.warehouse_id as location_id',
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = cr.company_id) as company_name'),
            )
            ->leftJoin('documents as d', 'crt.document_id', '=', 'd.id')
            ->leftJoin('transactions as t', 'crt.transaction_id', '=', 't.id')
            ->leftJoin('cash_registers as cr', 'crt.cash_registers_id', '=', 'cr.id')
            ->leftJoin('users as us', 'us.id', '=', 'cr.user_id')
            ->whereBetween('cr.created_at', [$this->start_date, $this->end_date])
            ->whereIn('crt.type', ['Income', 'Expense', 'open'])
            ->when(!empty($category), function ($query) use ($category) {
                return $query->join("settings", "settings.company_id", "=", "cr.company_id")
                    ->where("settings.key", "company.company_category")
                    ->where("settings.value", $category);
            })
            ->where(function ($query) {
                $query->where('d.type', 'pos-order')
                    ->orWhereNull('d.id');
            })
            // main category filter
            ->when(!empty($topCategory), function ($query) use ($topCategory) {
                return $query->join("settings as s", "s.company_id", "=", "cr.company_id")
                    ->where("s.key", "company.main_company_category")
                    ->where("s.value", $topCategory);
            })
            ->when(!empty($period), function ($query) use ($period) {
                $start = "00:00:00";
                $end = "12:00:00";
                if ($period == "Evening") {
                    $start = "12:00:01";
                    $end = "23:59:59";
                }
                return $query->whereRaw("TIME(cr.created_at) BETWEEN ? AND ?", [$start, $end]);
            })
            ->whereIn("cr.company_id", $tenantIds)
            ->groupBy("cr.id", "cr.user_id", "cr.status", "cr.company_id")
            ->orderBy('cr.status', 'desc')
            ->get();
        $cash_register_table = $this->paginate($cash_register_table, 100, null, ['path' => $request->url()]);

        $cash_register_table->each(function ($item) {
            $item->total = number_format($item->total);
        });

        return $cash_register_table;
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }



    public function getNumberOfShiftByStatus(Request $request)
    {
        $category = $request->has('category') ? $request->category : null;
        $topCategory = $request->has('topCategory') ? $request->topCategory : null;
        $star_time = $request->start_time ?? "00:00:00";
        $end_time = $request->end_time ?? "23:59:59";
        $operator_company = operator()->companies()->get(["id"])->pluck("id")->toArray();
        $period = $request->has('shiftPeriod') ? $request->shiftPeriod : null;

        if (empty($request->tenant_id)) {
            $request->merge(["tenant_id" => $operator_company]);
        }

        $number_status = CashRegister::select(
            DB::raw("COUNT(*) as number_of_shift"),
            DB::raw("cash_registers.status")
        )
            ->withoutGlobalScopes([Company::class])
            ->whereIn('cash_registers.company_id', $request->tenant_id)
            ->whereBetween('created_at', [$request->start_date . " " . $star_time, $request->end_date . " " . $end_time])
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
            ->when(!empty($period), function ($query) use ($period) {
                $start = "00:00:00";
                $end = "12:00:00";
                if ($period == "Evening") {
                    $start = "12:00:01";
                    $end = "23:59:59";
                }
                return $query->whereRaw("TIME(cash_register.created_at) BETWEEN ? AND ?", [$start, $end]);
            })
            ->groupBy('status')
            ->get();

        return $number_status;
    }
}
