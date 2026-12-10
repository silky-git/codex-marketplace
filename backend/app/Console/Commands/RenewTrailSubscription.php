<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Scopes\Company;
use Illuminate\Console\Command;
use App\Models\Subscriptions\CompanySubscription;

class RenewTrailSubscription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'renew:trail-subscriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto renew subscription for trial period';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $company_subscriptions = CompanySubscription::withoutGlobalScope(Company::class)
            ->with(['plan'])
            ->get();
        $today = Carbon::now()->startOfDay();

        foreach ($company_subscriptions as $subscription) {
            $plan = $subscription->plan;

            if (!empty($plan) && $plan->is_trial) {
                $start_date = Carbon::parse($subscription->start_date)->startOfDay();
                $duration_in_months = $subscription->plan->duration;
                $end_date = $start_date->copy()->addMonths($duration_in_months);

                if ($today->greaterThanOrEqualTo($end_date) && $subscription->enabled == 1) {
                    // Disable the current subscription
                    $subscription->enabled = 0;
                    $subscription->save();

                    // Create a new subscription as a renewal
                    $newSubscription = $subscription->replicate();
                    $newSubscription->start_date = $today->format('Y-m-d');
                    $newSubscription->end_date = $today->copy()->addMonths($duration_in_months)->format('Y-m-d');
                    $newSubscription->enabled = 1;
                    $newSubscription->features = json_encode(
                        $this->sum_features(
                            json_decode($subscription->plan->features, true),
                            json_decode($subscription->features, true)
                        )
                    );
                    $newSubscription->save();
                }
            }
        }

        return 0;
    }

    /**
     * Sum features of the plan and the current subscription.
     *
     * @param array $default_plan
     * @param array $current_plan
     * @return array
     */
    private function sum_features(array $default_plan = [], array $current_plan = [])
    {
        $result = [];

        foreach ($default_plan as $key => $value) {
            if (in_array($key, ['items', 'vendors', 'warehouse', 'users'])) {
                // Fixed values that shouldn't be summed
                $result[$key] = $value;
            } else {
                // Summing up features
                $result[$key] = isset($current_plan[$key]) ? (int)$current_plan[$key] + (int)$value : (int)$value;
            }
        }

        return $result;
    }
}
