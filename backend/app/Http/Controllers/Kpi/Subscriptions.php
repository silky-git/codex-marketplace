<?php

namespace App\Http\Controllers\Kpi;

use Illuminate\Http\Request;
use App\Abstracts\Http\Controller;
use App\Models\Kpi\Setting\Setting;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Warehouse;
use App\Scopes\Company;
use App\Models\Common\Company as ModelCompany;


class Subscriptions extends Controller
{
    public function index(Request $request)
    {
        $operator_company = operator()->companies()->get(["id"]);
        $operator_company = $operator_company->pluck("id")->toArray();

        $subscriptions  = DB::table("companies as c")
            ->select(
                DB::raw('(SELECT value FROM settings WHERE settings.key = "company.name" AND settings.company_id = c.id) as company_name'),
                "c.id as tenant_id",
                'cs.features',
                'cs.start_date',
                'cs.end_date',
                'cs.enabled',
                DB::raw('IF(cs.enabled = 1, "Active", "Inactive") as status')
            )
            ->join("company_subscriptions as cs", "cs.company_id", "=", "c.id")
            ->whereIn("c.id", $operator_company)
            ->orderBy("cs.end_date")
            ->orderBy("cs.enabled", "DESC")
            ->when(!empty($request->tenant_id), function ($query) use ($request) {
                return $query->whereIn('c.id', $request->tenant_id);
            })
            ->paginate(100);

            $subscriptions->getCollection()->transform(function ($subscription) {
                $subscription->features = json_decode($subscription->features);
                return $subscription;
            });


            return response()->json([
                'status' => true,
                'success' => true,
                'error' => false,
                'message' => 'Subscriptions fetched successfully',
                'data' => $subscriptions
            ]);
    }
}
