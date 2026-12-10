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
        // Add is_admin column to operator_users table
        Schema::table('operator_users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('locale');
            $table->boolean("is_alula")->default(true)->after('is_admin');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove is_admin column from operator_users table
        Schema::table('operator_users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
            $table->dropColumn('is_alula');
        });
    }
};
