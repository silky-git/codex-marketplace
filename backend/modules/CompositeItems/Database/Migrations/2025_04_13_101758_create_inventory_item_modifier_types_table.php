<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemModifierTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //add type field on inventory_item_modifiers
        Schema::table('inventory_item_modifiers', function (Blueprint $table) {
            $table->enum('type', ['items', 'composite-items'])->default('items')->after('item_id');
            //composite_item_id nullable after item_id
            $table->unsignedBigInteger('composite_item_id')->nullable()->after('item_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //remove type field on inventory_item_modifiers
        Schema::table('inventory_item_modifiers', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('composite_item_id');
        });
    }
}
