<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCompanyIdGatewayeResponse extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //alter payment_gateway_responses table add company
        Schema::table('payment_gateway_responses', function (Blueprint $table) {
            $table->integer('company_id')->after("merchant_id");
            $table->integer('document_number')->after("company_id")->comment("document id");
            $table->index('company_id');
            $table->index('document_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_gateway_responses', function (Blueprint $table) {
            $table->dropColumn('company_id');
            $table->dropColumn('document_number');
        });
    }
}
