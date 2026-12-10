<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMinMaxColmsToModifiersGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_modifiers_group', function (Blueprint $table) {
            // add min and max colms we use these colms to identify how many modfiere from the group can be selected
            $table->integer('min')->default('0')->after('name');
            $table->integer('max')->default('1')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_modifiers_group', function (Blueprint $table) {
            $table->dropIfExists('min');
            $table->dropIfExists('max');
        });
    }
}
