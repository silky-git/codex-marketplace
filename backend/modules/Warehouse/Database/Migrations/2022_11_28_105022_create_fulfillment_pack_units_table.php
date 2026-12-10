<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFulfillmentPackUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fulfillment_pack_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('document_fulfillment_id');
            $table->string('uom');
            $table->float('height', 8, 2);
            $table->float('width', 8, 2);
            $table->float('length', 8, 2);
            $table->float('weight', 8, 2);
            $table->boolean('is_fragile')->default(false);
            $table->boolean('is_packed')->default(false);
            $table->string('name');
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
        Schema::dropIfExists('fulfillment_pack_units');
    }
}
