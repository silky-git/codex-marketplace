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
    /** is approved = 0 =  pending -> 0 ,   is approved = 1 =  approved -> 1 ,is approved = 2 =  rejected -> 2 ,  is approved = 3 =  requested -> 3 ,  */
    Schema::table('companies', function (Blueprint $table) {
        $table->boolean('is_approved')->default(0)->after('enabled');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
{
    Schema::table('companies', function (Blueprint $table) {
        $table->dropColumn('is_approved');
    });
}
};
