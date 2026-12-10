<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTerminationDate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees_employees', function (Blueprint $table) {

            //check if column exists before adding
            if (!Schema::hasColumn('employees_employees', 'termination_date')) {
                $table->date('termination_date')->nullable()->after('hired_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees_employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees_employees', 'termination_date')) {
                $table->dropColumn('termination_date');
            }
        });
    }
}
