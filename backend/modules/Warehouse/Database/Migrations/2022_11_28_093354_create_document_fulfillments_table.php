<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;

class CreateDocumentFulfillmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document_fulfillments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id');
            $table->foreignId('warehouse_id');
            $table->foreignId('document_id');
            $table->timestamp('prepare_date');
            $table->string('name');
            $table->foreignId('assigned_user_id')->nullable();
            $table->foreignId('created_by');
            $table->string('status')->default(DocumentFulfillmentsStatus::PENDING->value);
            $table->string('delivery_type')->nullable();
            $table->string('carrier')->nullable();
            $table->string('tracking_number')->nullable();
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
        Schema::dropIfExists('document_fulfillments');
    }
}
