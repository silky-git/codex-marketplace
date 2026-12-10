<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWarehouseRacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_racks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('warehouse_id')->index();
            $table->foreignId('zone_id')->index();
            $table->string('code');
            $table->enum('status', ['e', 'f'])->comment('e=>empty, f=>full')->default('e');
            $table->decimal('lenght')->nullable();
            $table->decimal('width')->nullable();
            $table->decimal('height')->nullable();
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
        Schema::dropIfExists('warehouse_racks');
    }
}
