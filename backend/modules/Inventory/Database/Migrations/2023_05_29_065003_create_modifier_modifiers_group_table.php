<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModifierModifiersGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_modifier_modifiers', function (Blueprint $table) {

            $table->unsignedBigInteger('modifier_group_id');
            $table->unsignedBigInteger('modifier_id');
        
            $table->foreign('modifier_group_id',"inv_modifier_grp_id")->references('id')->on('inventory_modifiers_group');
            $table->foreign('modifier_id',"inv_modifier_id")->references('id')->on('inventory_modifiers');

            $table->primary(['modifier_group_id', 'modifier_id'],"inv_m_grp_id_inv_m_id_pk");

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_modifier_modifiers');
    }
}
