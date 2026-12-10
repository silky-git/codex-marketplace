<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinLocationInventoryItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bin_location_inventory_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('inventory_item_id')->index();
            $table->foreignId('bin_location_id')->index();
            $table->string('quantity')->index();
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
        Schema::dropIfExists('bin_location_inventory_items');
    }
}
