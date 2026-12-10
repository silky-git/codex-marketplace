<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DocumentModifierTaxes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document_modifier_taxes', function (Blueprint $table) {
            $table->id();
            
            $table->integer('company_id')->unsigned();

            $table->integer('tax_id')->unsigned();

            $table->integer('document_id')->unsigned();

            $table->bigInteger('document_modifier_id')->unsigned();

            $table->string('name')->nullable();

            $table->double('amount', 15, 2)->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('tax_id')->references('id')->on('taxes');
            $table->foreign('document_id')->references('id')->on('documents');
            $table->foreign('document_modifier_id')->references('id')->on('document_modifiers');
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('document_modifier_taxes');
    }
}
