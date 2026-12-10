<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWarehouseZonesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_zones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('warehouse_id')->index();
            $table->string('code');
            $table->string('name')->nullable();
            $table->string('description',1024)->nullable();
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
        Schema::dropIfExists('warehouse_zones');
    }
}
