<?php

namespace App\Jobs\Subscription;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Subscriptions\CompanySubscription;
use App\Models\Subscriptions\Plan;
use App\Models\Subscriptions\SubscriptionPlan;
use Carbon\Carbon;

class CreateSubscription extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): CompanySubscription
    {
        \DB::transaction(function () {
            $this->disableCurrentPlans();
            $plan = $this->getPlanDetails();
            $features = json_decode($plan->features, true);            
            $start_date =  '';
            $this->model = CompanySubscription::create([
                "company_id" => $this->request->company_id,
                "plan_id" => $this->request->plan_id,
                "features" => json_encode($features),
                "start_date" => Carbon::parse($this->request->start_date)->format("Y-m-d"),
                "end_date" => Carbon::parse($this->request->start_date)->addMonths($plan->duration ?? 1)->format("Y-m-d"),
                "enabled" => 1,
            ]);
        });

        return $this->model;
    }


    private function disableCurrentPlans()
    {
        return CompanySubscription::withoutGlobalScope(Company::class)
            ->where("company_id", $this->request->company_id)
            ->where("enabled", 1)
            ->update(["enabled" => 0]);
    }


    private function getPlanDetails()
    {
        return SubscriptionPlan::find($this->request->plan_id);
    }
}
