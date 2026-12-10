<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMarketplaceCategoryIdToInventoryItemGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_item_groups', function (Blueprint $table) {
            Schema::table('inventory_item_groups', function (Blueprint $table) {
                $table->foreignId('marketplace_category_id')->nullable()->after('category_id')->constrained();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_item_groups', function (Blueprint $table) {
            $table->dropConstrainedForeignId('marketplace_category_id');
        });
    }
}
