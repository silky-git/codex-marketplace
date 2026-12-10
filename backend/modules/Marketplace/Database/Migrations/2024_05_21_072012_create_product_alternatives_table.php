<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductAlternativesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_alternatives', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->integer('company_id');

            $table->unsignedInteger('item_id');

            $table->foreign('item_id')->on('items')->references('id');

            $table->integer('alternative_id');

            $table->softDeletes();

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
        Schema::dropIfExists('product_alternatives');
    }
}
