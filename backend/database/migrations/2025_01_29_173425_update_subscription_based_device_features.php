<?php

use App\Enums\DeviceType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Models\Subscriptions\SubscriptionPlan;
use App\Models\Subscriptions\CompanySubscription;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        //get the data from subscription plan  decode the features and append the device limits

        $plans = SubscriptionPlan::all();

        foreach ($plans as $plan) {
            $features = json_decode($plan->features, true);
            $device_limits = DeviceType::limits();

            //set value device_limits each as unlimited
            $device_limits = array_map(function ($value) {
                return "unlimited";
            }, $device_limits);

            $device_key = \App\Enums\DeviceType::key();

            if (!isset($features[$device_key])) {
                $features[$device_key] = $device_limits;
                $plan->features = json_encode($features);
                $plan->save();
            }
        }


        //get the company subscription and append the device limits enabled = 1

        $company_subscriptions = DB::table('company_subscriptions')->where('enabled', 1)->get();

        foreach ($company_subscriptions as $company_subscription) {
            $features = json_decode($company_subscription->features, true);
            $device_limits = DeviceType::limits();

            //set value device_limits each as unlimited
            $device_limits = array_map(function ($value) {
                return "unlimited";
            }, $device_limits);

            $device_key = \App\Enums\DeviceType::key();

            if (!isset($features[$device_key])) {
                $features[$device_key] = $device_limits;
                DB::table('company_subscriptions')->where('id', $company_subscription->id)->update(['features' => json_encode($features)]);;
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //no need to rollback



    }
};
