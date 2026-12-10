<?php

namespace App\Jobs\Subscription;

use App\Abstracts\Job;
use App\Enums\DeviceType;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Subscriptions\SubscriptionPlan;

class CreatePlan extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): SubscriptionPlan
    {
        \DB::transaction(function () {
            $features = $this->request->get('features');

            $device_limits = $this->request->get('device_limits');

            $device_key = DeviceType::key();

            if (!empty($device_limits)) {
                $features[$device_key] = $device_limits;
            }


            $this->request->merge(["features" => json_encode($features)]);
            $this->model = SubscriptionPlan::create($this->request->except('_token', '_method', 'company_id'));
        });

        return $this->model;
    }
}
