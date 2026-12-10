<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ExpensesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tablePrefix = Schema::getConnection()->getTablePrefix();

        Schema::create('expenses_document_item_additions', function (Blueprint $table) use ($tablePrefix) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('document_item_id');
            $table->date('expense_date');

            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('document_item_id');
            $table->unique(['company_id', 'document_item_id', 'deleted_at'], $tablePrefix . 'exp_document_item_additions_unique');
        });

        Schema::create('expenses_expense_claim_details', function (Blueprint $table) use ($tablePrefix) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('document_id');
            $table->unsignedInteger('employee_id')->nullable();
            $table->boolean('reimburse')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('document_id');
            $table->index('employee_id');
            $table->unique(['company_id', 'document_id', 'employee_id', 'deleted_at'], $tablePrefix . 'exp_expense_claim_details_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('expenses_document_item_additions');
    }
}
