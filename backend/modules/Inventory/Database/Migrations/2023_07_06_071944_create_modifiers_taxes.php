<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModifiersTaxes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_modifier_taxes', function (Blueprint $table) {
            $table->id();
            
            $table->integer('company_id')->unsigned();
            $table->unsignedBigInteger('modifier_id')->unsigned();
            $table->integer('tax_id')->unsigned();
            $table->string('created_from')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('tax_id')->references('id')->on('taxes');
            $table->foreign('modifier_id')->references('id')->on('inventory_modifiers');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_modifier_taxes');
    }
}
