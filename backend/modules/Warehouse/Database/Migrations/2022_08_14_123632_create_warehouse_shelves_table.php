<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseShelvesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_shelves', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('zone_id')->index();
            $table->string('code')->unique();
            $table->string('color');
            $table->decimal('lenght')->nullable();
            $table->decimal('width')->nullable();
            $table->decimal('height')->nullable();
            $table->enum('status', ['e', 'f'])->comment('e=>empty, f=>full')->default('e');
            $table->string('rack');
            $table->string('bay');
            $table->string('level');
            $table->string('position')->nullable();
            $table->string('created_from')->nullable();
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('warehouse_shelves');
    }
}
