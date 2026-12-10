<?php

namespace App\Http\Controllers\SuperAdmin;

use Exception;
use Carbon\Carbon;
use App\Scopes\Company;
use App\Enums\DeviceType;
use Illuminate\Http\Request;
use App\Abstracts\Http\Controller;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscriptions\Subscription;
use App\Jobs\Subscription\CreateSubscription;
use App\Models\Common\Company as CompanyModel;
use App\Models\Subscriptions\SubscriptionPlan;
use App\Models\Subscriptions\CompanySubscription;

class Subscriptions extends Controller
{
    public function __construct()
    {

        $this->middleware('guest');
    }
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    public function index()
    {

        $subscriptions = CompanySubscription::withoutGlobalScope(Company::class)->orderBy("created_at", "DESC")->orderBy("enabled", "DESC")->collect();
        return view('super-admin.subscriptions.index', compact('subscriptions'));
    }


    public function create()
    {
        $companies = CompanyModel::get()->pluck("name", "id")->toArray();
        $plans = SubscriptionPlan::orderBy("name", "DESC")->pluck("name", "id");
        return view('super-admin.subscriptions.create', compact("companies", "plans"));
    }

    public function getPlansDetails(Request  $request)
    {
        $plans = SubscriptionPlan::find($request->id);

        // push device_limits_key to the plan object
        $plans->device_limits_key = DeviceType::key();
        return $plans;
    }


    public function store(SubscriptionRequest $request)
    {

        $response = $this->ajaxDispatch(new CreateSubscription($request));

        if ($response['success']) {
            $response['redirect'] = route('subscriptions.index');

            $message = trans('plans.subscription_created');

            flash($message)->success();
        } else {
            $response['redirect'] = route('subscriptions.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
}
