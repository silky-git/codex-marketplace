<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExtraSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('extra_subscriptions', function (Blueprint $table) {

		$table->integer('id',true)->unsigned();
		$table->integer('subscription_id');
		$table->integer('company_id');
		$table->json('features');
		$table->tinyInteger('enabled')->default('1');
        $table->timestamps();
		$table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('extra_subscriptions');
    }
}
