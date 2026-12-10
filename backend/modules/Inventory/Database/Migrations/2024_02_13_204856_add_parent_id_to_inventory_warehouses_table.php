<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentIdToInventoryWarehousesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_warehouses', function (Blueprint $table) {
            $table->unsignedInteger('parent_id')->nullable()->after('state');
            $table->foreign('parent_id')->references('id')->on('inventory_warehouses')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_warehouses', function (Blueprint $table) {
            $table->dropColumn('parent_id');
        });
    }
}
