<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adjustments_transfer_orders', function (Blueprint $table) {
            $table->integer('company_id');
            $table->integer('item_id')->nullable();
            $table->foreignId('warehouse_id');
            $table->string('business_name');
            $table->string('type');
            $table->string('class');
            $table->integer('quantity');
            $table->string('destination');
            $table->string('reason');
            $table->date('date');
            $table->string('created_from', 100)->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adjustments_transfer_orders');
    }
};
