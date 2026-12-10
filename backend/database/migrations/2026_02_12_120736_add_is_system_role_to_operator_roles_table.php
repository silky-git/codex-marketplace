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
        Schema::table('operator_roles', function (Blueprint $table) {
            $table->boolean('is_system_role')
                  ->nullable()
                  ->after('created_by')
                  ->comment('1 = system role, 0 = normal role');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('operator_roles', function (Blueprint $table) {
             $table->dropColumn('is_system_role');
        });
    }
};
