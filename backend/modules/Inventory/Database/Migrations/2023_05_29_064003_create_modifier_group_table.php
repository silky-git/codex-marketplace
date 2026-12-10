<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModifierGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_modifiers_group', function (Blueprint $table) {
            
            $table->bigIncrements('id');

            $table->integer('company_id');

            $table->json('name');

            $table->boolean('enabled')->default(true);
            
            $table->softDeletes();
            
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
        Schema::dropIfExists('inventory_modifiers_group');
    }
}
