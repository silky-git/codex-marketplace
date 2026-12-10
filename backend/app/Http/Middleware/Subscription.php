<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use App\Enums\DeviceType;
use App\Models\Common\Item;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Utilities\ResponseBuilder;

class Subscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $module = "")
    {
        $routeArray = $request->route()->getAction();
        $controllerAction = class_basename($routeArray['controller']);

        list($controller, $action) = explode('@', $controllerAction);

        // return $this->redirect(["maximum" => $this->getRowCount(), "title" => Str::singular("items") . "-----" . $action]);

        $company = company();
        $company_subscription =  $company->subscription;
        if (!empty($company_subscription)) {
            $module = !empty($module) ? $module : strtolower($controller);
            $features = json_decode($company_subscription->plan->features, true);
            $device_limits_key = DeviceType::key();

            $device_limits = $features[$device_limits_key] ?? [];

            if (isset($features[$device_limits_key])) {
                unset($features[$device_limits_key]);
            }
            
            $today = Carbon::now();
            $start_date = Carbon::parse($company_subscription->start_date)->format("Y-m-d");

            // Exhaustion of the allowed number
            $feature = !empty($features[$module]) ? $features[$module] : 0;


            if (in_array($module, array_keys($features)) && $features[$module] == "unlimited" && $company_subscription->is_valid) {
                return $next($request);
            }

            if ($action != "import") {

                if (
                    in_array($module, array_keys($features)) &&
                    ((!is_string($feature) || $feature == "unlimited") && $feature <= $this->get_count($module) || Carbon::parse($today)->diffInMonths($start_date) >= $company_subscription->plan->duration)
                ) {
                    return $this->redirect(["maximum" => $feature, "title" => Str::singular($module)]);
                }
            } else {
                if (
                    in_array($module, array_keys($features)) &&
                    ((!is_string($feature) || $feature == "unlimited") && $feature < $this->get_count($module) + $this->getRowCount() || Carbon::parse($today)->diffInMonths($start_date) >= $company_subscription->plan->duration)
                ) {
                    return $this->redirect(["maximum" => $feature, "title" => Str::singular($module)],["redirect" => redirect()->back()->getTargetUrl()]);
                }
            }
        } else {
            flash(trans('errors.body.page_not_found'))->error()->important();
            // normal 404 view page feedback
            return redirect()
                ->back()
                ->withErrors(['msg', trans('errors.body.page_not_found')]);
        }
        return $next($request);
    }

    private function redirect($trnas = [], $reponse = [])
    {

        if (request()->is(company_id() . '/api/*')) {
            return $this->respondWithError(
                __('subscriptions.messages.expired_exhaustion_allowed', $trnas),
                403
            );
        }

        flash(__('subscriptions.messages.expired_exhaustion_allowed', $trnas))->error()->important();
        //IF REQUEST IS AJAX
        if (request()->ajax()) {
            return response()->json(array_merge([
                'success' => false,
                'error' => true,
                'message' => __('subscriptions.messages.expired_exhaustion_allowed', $trnas),
                'html' => "<div class=\"flex items-center ltr:pr-3 rtl:pl-3\"><span data-notify=\"icon\" class=\"alert-icon flex items-center ltr:mr-2 rtl:ml-2\"><span class=\"material-icons text-2xl\">error_outline</span></span> <span class=\"alert-text\"><span>" . __('subscriptions.messages.expired_exhaustion_allowed') . " </span></span></div>",
                "redirect" => null
            ], $reponse));
        }



        return redirect()
            ->back()
            ->withErrors(['msg', trans('errors.body.page_not_found')]);
    }


    private function get_count($key)
    {
        $count_plans =  [
            "invoices" => Document::whereIn("type", ["invoice", "pos-order"])->count(),
            "items" => Item::count(),
            "customers" => Contact::where('type', 'customer')->count(),
            "vendors" => Contact::where('type', 'vendor')->count(),
            "bills" => Document::where("type", "bill")->count(),
            "users" => company()->users()->count(),
        ];

        $rtn =  isset($count_plans[$key]) ?  $count_plans[$key] : 0;
        return $rtn;
    }

    public function respondWithError($msg = null, $api_code = 500)
    {
        return ResponseBuilder::asError($api_code)->withMessage($msg['message'] ?? $msg)->withHttpCode($api_code)->build();
    }


    public function getRowCount()
    {
        // dd(request()->file("import")->extension());
        $highestRow = 0;
        if (request()->hasFile("import") && in_array(request()->file("import")->extension(), explode(",", config("excel.imports.extensions")))) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(request()->file('import'));
            $highestRow = $spreadsheet->getActiveSheet()->getHighestRow() - 1;
        }
        return $highestRow;
    }
}
