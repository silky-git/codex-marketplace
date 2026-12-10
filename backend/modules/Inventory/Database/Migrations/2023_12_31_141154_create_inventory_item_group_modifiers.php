<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemGroupModifiers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_group_modifiers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->integer('item_group_id');
            $table->integer('modifier_group_id');
            $table->integer('modifier_id');

            $table->string('created_by', 30)->nullable();
            $table->string('created_from', 30)->nullable();

            $table->timestamps();
            $table->softDeletes();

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
        Schema::dropIfExists('inventory_item_group_modifiers');
    }
}
