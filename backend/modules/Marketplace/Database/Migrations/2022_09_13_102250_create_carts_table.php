<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->primary(['user_id', 'item_id']);
            $table->unsignedInteger('quantity');
           
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id');

            $table->unsignedInteger('item_id');
            $table->foreign('item_id')->on('items')->references('id');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
