<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemBatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_batches', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('number');
            $table->double('sale_price', 15, 4)->nullable();
            $table->double('purchase_price', 15, 4)->nullable();
            $table->string('created_by', 30)->nullable();
            $table->string('created_from', 30)->nullable();

            $table->softDeletes();

            $table->timestamps();

            $table->index('number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_item_batches');
    }
}
