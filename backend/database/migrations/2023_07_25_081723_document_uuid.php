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
        if (Schema::hasTable('documents') && !Schema::hasColumn('documents', 'uuid')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->uuid('uuid')->nullable()->after('id');
            });
        }
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('documents') && !Schema::hasColumn('documents', 'uuid')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('uuid');
            });
        }
    }
};