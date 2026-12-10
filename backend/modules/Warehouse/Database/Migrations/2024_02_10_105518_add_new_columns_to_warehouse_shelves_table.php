<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewColumnsToWarehouseShelvesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_shelves', function (Blueprint $table) {
            $table->foreignId('warehouse_id')->after('company_id')->index();
            $table->foreignId('rack_id')->after('zone_id')->index();
            $table->dropColumn('rack')->nullable();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_shelves', function (Blueprint $table) {
            $table->dropColumn('warehouse_id');
            $table->dropColumn('rack_id');
        });
    }
}
