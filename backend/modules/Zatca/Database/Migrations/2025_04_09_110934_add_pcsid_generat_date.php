<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPcsidGeneratDate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('zatca_setting_keys', function (Blueprint $table) {
            $table->timestamp('pcsid_generated_date')->nullable()->after('csid_id_production');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('zatca_setting_keys', function (Blueprint $table) {
            $table->dropColumn('pcsid_generated_date');
        });
    }
}
