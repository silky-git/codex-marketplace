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
        Schema::table('operator_users', function (Blueprint $table) {
            if (!Schema::hasColumn('operator_users', 'operator_role_id')) {
                $table->unsignedBigInteger('operator_role_id')
                      ->nullable()
                      ->after('enabled');

                $table->foreign('operator_role_id')
                      ->references('id')
                      ->on('operator_roles')
                      ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('operator_users', function (Blueprint $table) {
            if (Schema::hasColumn('operator_users', 'operator_role_id')) {
                $table->dropForeign(['operator_role_id']);
                $table->dropColumn('operator_role_id');
            }
        });
    }
};
