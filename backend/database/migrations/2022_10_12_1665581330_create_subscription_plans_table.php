<?php

use App\Models\Subscriptions\SubscriptionPlan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionPlansTable extends Migration
{
    public function up()
    {
        if(!Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {

                $table->integer('id', true)->unsigned();
                $table->text('name');
                $table->json('features');
                $table->tinyInteger('enabled')->default('1');
                $table->integer('duration');
                $table->double('price',7,2);
                $table->tinyInteger('is_trial')->default('0');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::hasTable("subscription_plans")) {
            SubscriptionPlan::insert([
                [
                    "name" => json_encode(["ar-SA" => "فريميوم", "en-GB" => "freemium", "ko-KR" => "프리미엄"]),
                    "features" => json_encode([
                        "invoices" => 100,
                        "bills" => 100,
                        "items" => 50,
                        "customers" => 15,
                        "vendors" => 5,
                        "users" => 1,
                        "warehouses" => 1,
                    ]),
                    "enabled" => 1,
                    "price" => 0,
                    "duration" => 1,
                    "is_trial" => 1,
                ],
                [
                    "name" => json_encode(["ar-SA" => "الممتازة", "en-GB" => "premium", "ko-KR" => "프리미엄"]),
                    "features" => json_encode([
                        "invoices" => "unlimited",
                        "bills" => "unlimited",
                        "items" => "unlimited",
                        "customers" => "unlimited",
                        "vendors" => "unlimited",
                        "warehouses" => "unlimited",
                    ]),
                    "enabled" => 1,
                    "price" => 999,
                    "duration" => 1,
                    "is_trial" => 0,
                ]
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('subscription_plans');
    }
}
