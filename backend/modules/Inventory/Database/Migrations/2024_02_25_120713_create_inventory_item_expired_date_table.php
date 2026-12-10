<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemExpiredDateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_expired_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('inventory_item_id');
            $table->unsignedInteger('company_id');
            $table->foreign('inventory_item_id')->references('id')->on('inventory_items');
            $table->foreign('company_id')->references('id')->on('companies');

            $table->timestamp('expired_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_item_expired_date');
    }
}
