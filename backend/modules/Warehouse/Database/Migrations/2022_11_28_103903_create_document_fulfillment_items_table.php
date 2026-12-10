<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Warehouse\Enums\FulfillmentItemStatus;

class CreateDocumentFulfillmentItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document_fulfillment_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('document_fulfillment_id');
            $table->foreignId('document_item_id');
            $table->integer('quantity');
            $table->integer('picked_quantity')->default(0);
            $table->string('status')->default(FulfillmentItemStatus::UNPICKED->value);
            $table->longText('issue_note')->nullable();
            $table->string('location_name');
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
        Schema::dropIfExists('document_fulfillment_items');
    }
}
