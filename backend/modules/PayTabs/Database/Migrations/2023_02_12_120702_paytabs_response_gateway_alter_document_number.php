<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class PaytabsResponseGatewayAlterDocumentNumber extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //before alter  check document_number exists and change  to varchar 225
        if (Schema::hasColumn('payment_gateway_responses', 'document_number')) {
            Schema::table('payment_gateway_responses', function (Blueprint $table) {
                $table->string('document_number', 225)->change();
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
        //before alter  check document_number exists and change  to varchar 255
        if (Schema::hasColumn('paytabs_response', 'document_number')) {
            Schema::table('paytabs_response', function (Blueprint $table) {
                $table->string('document_number', 255)->change();
            });
        }
    }
}
