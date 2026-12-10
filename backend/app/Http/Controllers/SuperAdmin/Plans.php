<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Enums\DeviceType;
use App\Models\Common\Company;
use App\Models\ExtraSubscription;
use App\Abstracts\Http\Controller;
use App\Jobs\Subscription\CreatePlan;
use App\Models\Subscriptions\SubscriptionPlan;
use App\Http\Requests\SuperAdmin\Plan as Request;
use App\Models\Subscriptions\CompanySubscription;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Plans extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $plans = SubscriptionPlan::orderBy("id", "ASC")->collect();
        return view('super-admin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $device_limits = DeviceType::limits();
        return view('super-admin.plans.create', compact('device_limits'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreatePlan($request));

        if ($response['success']) {
            $response['redirect'] = route('plans.index');

            $message = trans('plans.plan_created');

            flash($message)->success();
        } else {
            $response['redirect'] = route('plans.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        return view('super-admin.plans.edit', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        try {
            $plan = SubscriptionPlan::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            $message = $e->getMessage();
            flash($message)->error();
            return  [
                'success' => false,
                'error' => true,
                'data' => null,
                'message' => "",
                'redirect' => route('plans.index'),
            ];
        }

        $name = $request->name;
        $nm = [];
        array_walk($name, function ($value, $key) use (&$nm) {
            $nm[str_replace("_", "-", $key)] = $value;
        });

        $features = $request->get('features');

        $device_limits = $request->get('device_limits');

        $device_key = DeviceType::key();

        if (!empty($device_limits)) {
            $features[$device_key] = $device_limits;
        }

        $request->merge(["name" => $nm, "features" => json_encode($features)]);

        $plan->update($request->except('_token', '_method', 'company_id'));

        $message = trans('plans.plan_edited');
        flash($message)->success();

        $response = [
            'success' => true,
            'error' => false,
            'data' => null,
            'message' => '',
            'input' => $request->all(),
            'redirect' => route('plans.index'),
        ];

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $plan = SubscriptionPlan::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            $message = $e->getMessage();
            flash($message)->error();
            return  [
                'success' => false,
                'error' => true,
                'data' => null,
                'message' => $e->getMessage(),
                'redirect' => route('plans.index'),
            ];
        }

        $plan->delete();
        $response = [
            'success' => true,
            'error' => false,
            'data' => null,
            'message' => "",
            'redirect' => route('plans.index'),
        ];

        $message = trans('plans.plan_deleted');
        flash($message)->success();

        return response()->json($response);
    }
}
