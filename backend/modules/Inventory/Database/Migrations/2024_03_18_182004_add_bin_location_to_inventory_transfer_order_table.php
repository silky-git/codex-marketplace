<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBinLocationToInventoryTransferOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_transfer_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('source_bin_location')->nullable();
            $table->unsignedBigInteger('destination_bin_location')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_transfer_orders', function (Blueprint $table) {
            $table->dropColumn('source_bin_location');
            $table->dropColumn('destination_bin_location');
        });
    }
}
