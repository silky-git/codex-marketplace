<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DocumentModifiersTable extends Migration
{
    public function up()
    {

        Schema::create('document_modifiers', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->integer('company_id')->nullable()->unsigned();
            $table->foreign('company_id')->references('id')->on('companies');

            $table->unsignedInteger('document_item_id')->comment('Foreign key of document items');
            $table->foreign('document_item_id')->on('document_items')->references('id');

            $table->unsignedInteger('document_id');
            $table->foreign('document_id')->on('documents')->references('id');

            $table->unsignedBigInteger('modifier_id');
            $table->foreign('modifier_id')->on('inventory_modifiers')->references('id');

            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->integer('quantity')->default(1);
            $table->double('price', 15, 4)->default(0);
            $table->double('discount', 15, 4)->default(0)->nullable();
            $table->double('tax', 15, 4)->default(0);
            $table->double('total', 15, 4)->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('document_modifiers');
    }
}
