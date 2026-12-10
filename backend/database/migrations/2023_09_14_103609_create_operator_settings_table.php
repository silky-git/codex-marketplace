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
        Schema::create('operator_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('operator_user_id');
            $table->string('key');
            $table->text('value')->nullable();

            $table->softDeletes();

            $table->index('operator_user_id');
            $table->unique(['operator_user_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('operator_settings');
    }
};
