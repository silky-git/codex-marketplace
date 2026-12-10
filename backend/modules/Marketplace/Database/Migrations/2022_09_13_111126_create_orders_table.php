<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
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
            // $table->integer('billing_tax');

            $table->enum('payment_method',['cash','visa']);

            $table->enum('status',[1,2,3,4,5])->default(1)->comment('[1=>orderd, 2=>processing, 3=>shipped, 4=>deliverd,5=>error]');
            $table->string('error')->nullable();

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
        Schema::dropIfExists('orders');
    }
}
