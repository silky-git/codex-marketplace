<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModifiersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_modifiers', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->integer('company_id');

            $table->json('name');

            $table->enum('type',['checkbox','radiobutton', 'counter', 'string']);

            $table->float('price');

            $table->boolean('enabled')->default(true);

            $table->integer('quantity')->default(0);

            $table->integer('limit')->default(0);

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
        Schema::dropIfExists('inventory_modifiers');
    }
}
