<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('itba_vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('document_id');
            $table->string('model')->nullable();
            $table->string('make')->nullable();
            $table->string('registration')->nullable();
            $table->string('plate_number')->nullable();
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
        Schema::dropIfExists('itba_vehicles');
    }
};
