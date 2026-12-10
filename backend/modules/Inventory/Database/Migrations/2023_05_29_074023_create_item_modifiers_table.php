<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemModifiersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_modifiers', function (Blueprint $table) {
            
            $table->bigIncrements('id');

            $table->integer('company_id');

            $table->foreignId('item_id');

            $table->unsignedBigInteger('modifier_group_id');
            $table->unsignedBigInteger('modifier_id');

            $table->foreign('modifier_group_id')->references('id')->on('inventory_modifiers_group');
            $table->foreign('modifier_id')->references('id')->on('inventory_modifiers');

            $table->timestamps();

            $table->index('company_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_item_modifiers');
    }
}
