<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTypeColToCompositeItemsCompositeItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('composite_items_composite_items', function (Blueprint $table) {
            $table->enum('type', ['pre_prepared', 'prepare_on_demand'])->default('pre_prepared');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('composite_items_composite_items', function (Blueprint $table) {
            $table->dropIfExists('type');
        });
    }
}
