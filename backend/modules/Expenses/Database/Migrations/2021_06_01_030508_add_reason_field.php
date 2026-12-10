<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddReasonField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses_expense_claim_details', function (Blueprint $table) {
            $table->string('reason')
                ->nullable()
                ->after('reimburse');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expenses_expense_claim_details', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
    }
}
