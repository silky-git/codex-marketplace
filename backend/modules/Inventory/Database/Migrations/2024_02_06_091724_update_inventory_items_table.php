<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateInventoryItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_id')->nullable()->after('vendor_id');
            $table->unsignedBigInteger('bin_location_id')->after('batch_id')->nullable();
            $table->date('expire_date')->after('bin_location_id')->nullable();
            $table->date('production_date')->after('expire_date')->nullable();
            $table->date('receive_date')->after('production_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropColumn('batch_id');
            $table->dropColumn('bin_location_id');
            $table->dropColumn('expire_date');
            $table->dropColumn('production_date');
            $table->dropColumn('receive_date');
        });
    }
}
