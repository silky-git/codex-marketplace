<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCostCenterLedgerTable extends Migration
{
    public function up()
    {
        Schema::create('cost_center_ledger', function (Blueprint $table) {

            $table->increments('id')->unsigned();
            $table->integer('company_id')->unsigned()->index();
            $table->integer('account_id')->nullable()->unsigned()->index();
            $table->integer('cost_center_id')->unsigned();
            $table->string('ledgerable_type', 191);
            $table->integer('ledgerable_id')->unsigned();
            $table->datetime('issued_at');
            $table->string('entry_type', 191);
            $table->integer('precentage')->nullable();
            $table->decimal('credit', 15, 4);
            $table->decimal('debit', 15, 4);
            $table->string('reference', 191)->nullable()->default('NULL');
            $table->string('notes', 191)->nullable()->default('NULL');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cost_center_ledger');
    }
}
