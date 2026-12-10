<?php

use Carbon\Carbon;
use App\Models\Common\Company;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Models\Subscriptions\SubscriptionPlan;
use App\Models\Subscriptions\CompanySubscription;

class CreateCompanySubscriptionsTable extends Migration
{
    public function up()
    {

        if(!Schema::hasTable('company_subscriptions')) {
            Schema::create('company_subscriptions', function (Blueprint $table) {

                $table->integer('id', true)->unsigned();
                $table->integer('company_id');
                $table->integer('plan_id');
                $table->json('features');
                $table->date('start_date');
                $table->date('end_date');
                $table->tinyInteger('enabled')->default('1');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::hasTable("company_subscriptions")) {
            $companies = Company::get("id");

            // Get the premium plan and assign it to all companies. This should be changed to the merge of the free plan and the premium plan
            // TODO: Subscritpion plan to trail after merge
            $plan = SubscriptionPlan::find(2);

            if (!empty($companies) && !empty($plan)) {
                foreach ($companies as $key => $company) {
                    CompanySubscription::create([
                        "company_id" => $company->id,
                        "plan_id" => $plan->id,
                        "features" => $plan->features,
                        "start_date" => Carbon::now()->format("Y-m-d"),
                        // Subscritpion plan to trail after merge. Change this as well to be month instead of year
                        // "end_date" => Carbon::now()->addMonth($plan->duration)->format("Y-m-d"),
                        "end_date" => Carbon::now()->addYear($plan->duration)->format("Y-m-d"),
                        "enabled" => 1,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('company_subscriptions');
    }
}
