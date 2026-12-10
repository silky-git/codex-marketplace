<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_order', function (Blueprint $table) {
            $table->primary(['item_id', 'order_id']);

            $table->unsignedInteger('order_id');
            // $table->foreign('order_id')->on('users')->references('id');

            $table->unsignedInteger('item_id');
            // $table->foreign('item_id')->on('items')->references('id');

            $table->unsignedInteger('quantity');
            $table->unsignedInteger('billing_price');

            $table->softDeletes();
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
        Schema::dropIfExists('item_order');
    }
}
