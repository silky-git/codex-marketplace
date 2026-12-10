<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ExpensesV110 extends Migration
{
    private $tablePrefix;

    public function __construct()
    {
        $this->tablePrefix = Schema::getConnection()->getTablePrefix();
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('expenses_expense_claim_details', function (Blueprint $table) {
            $table->unsignedInteger('approver_id')
                ->nullable()
                ->after('document_id');

            $table->index('approver_id');
            $table->dropUnique($this->tablePrefix . 'exp_expense_claim_details_unique');
            $table->unique(['company_id', 'document_id', 'employee_id', 'approver_id', 'deleted_at'], $this->tablePrefix . 'exp_expense_claim_details_unique');
        });

        Schema::create('expenses_approver_employee', function (Blueprint $table) {
            $table->foreignId('employee_id');
            $table->foreignId('user_id');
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
            $table->dropIndex(['approver_id']);
            $table->dropUnique($this->tablePrefix . 'exp_expense_claim_details_unique');
            $table->unique(['company_id', 'document_id', 'employee_id', 'deleted_at'], $this->tablePrefix . 'exp_expense_claim_details_unique');
        });

        Schema::table('expenses_expense_claim_details', function (Blueprint $table) {
            $table->dropColumn('approver_id');
        });

        Schema::dropIfExists('expenses_approver_employee');
    }
}
