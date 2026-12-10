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
        Schema::create('operator_role_permission', function (Blueprint $table) {
            $table->unsignedBigInteger('operator_role_id');
            $table->unsignedBigInteger('operator_permission_id');

            $table->primary(['operator_role_id', 'operator_permission_id']);

            $table->foreign('operator_role_id')
                  ->references('id')
                  ->on('operator_roles')
                  ->cascadeOnDelete();

            $table->foreign('operator_permission_id')
                  ->references('id')
                  ->on('operator_permissions')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('operator_role_permission');
    }
};
