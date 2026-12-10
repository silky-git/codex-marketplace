<?php

use App\Models\Document\DocumentItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDocumentItemTypeColToDocumentFulfillmentItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('document_fulfillment_items', function (Blueprint $table) {
            $table->string('document_item_type')->after('document_item_id');
        });

        // Set default value after table creation
        $defaultDocumentItemType = get_class(new DocumentItem());
        DB::table('document_fulfillment_items')->update(['document_item_type' => $defaultDocumentItemType]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('document_fulfillment_items', function (Blueprint $table) {
            $table->dropColumn('document_item_type');
        });
    }
}
