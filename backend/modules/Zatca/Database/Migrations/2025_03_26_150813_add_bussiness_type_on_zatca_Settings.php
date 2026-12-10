<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBussinessTypeOnZatcaSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('zatca_settings', function (Blueprint $table) {
            $table->string("business_type")->default('1100')->after('egsSerialNumber')->comment('the business type 0100 for Simplified Tax Invoice|Simplified Debit Note|Simplified Credit Note 1000 for Standard Tax Invoice|Standard Debit Note|Standard Credit Note. 1100 for all six sample invoices.');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('zatca_settings', function (Blueprint $table) {
            $table->dropColumn('business_type');
        });
    }
}
