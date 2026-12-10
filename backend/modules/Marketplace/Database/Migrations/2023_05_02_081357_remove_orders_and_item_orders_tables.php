<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveOrdersAndItemOrdersTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('item_order');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->foreignId('company_id');
                //user details
                $table->string('billing_email')->nullable();
                $table->string('billing_name')->nullable();
                $table->string('billing_phone')->nullable();
                //address details
                $table->string('billing_country')->nullable();
                $table->string('billing_city')->nullable();
                $table->string('billing_neighborhood')->nullable();
                $table->string('billing_street')->nullable();
                $table->string('billing_line1');
                $table->string('billing_line2')->nullable();

                $table->integer('billing_subtotal');
                $table->integer('billing_total');

                $table->enum('payment_method', ['cash', 'visa']);

                $table->enum('status', [1, 2, 3, 4, 5])->default(1)->comment('[1=>orderd, 2=>processing, 3=>shipped, 4=>deliverd,5=>error]');
                $table->string('error')->nullable();

                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('item_order')) {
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
    }
}
