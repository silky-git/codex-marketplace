<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBatchIdColToInventoryTransferOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_transfer_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_id')->nullable()->after('transfer_quantity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_transfer_order_items', function (Blueprint $table) {
            $table->dropColumn('batch_id');
        }); 
    }
}
