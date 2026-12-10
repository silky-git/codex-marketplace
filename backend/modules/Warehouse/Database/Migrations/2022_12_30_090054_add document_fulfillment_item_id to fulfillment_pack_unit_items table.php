<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDocumentFulfillmentItemIdToFulfillmentPackUnitItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fulfillment_pack_unit_items', function($table) {
            $table->foreignId('document_fulfillment_item_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fulfillment_pack_unit_items', function($table) {
            $table->dropColumn('document_fulfillment_item_id');
        });
    }
}
