<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateInventoryItemBatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_item_batches', function (Blueprint $table) {
            $table->double('total_opening_stock', 7, 2)->nullable()->after('purchase_price');
            $table->double('total_opening_stock_value', 7, 2)->nullable()->after('total_opening_stock');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_item_batches', function (Blueprint $table) {
            $table->dropColumn('total_opening_stock');
            $table->dropColumn('total_opening_stock_value');
        });
    }
}
