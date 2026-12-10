<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        if (Schema::hasColumns('accounts', ['name', 'bank_name'])) {
            Schema::table('accounts', function (Blueprint $table) {
                $table->text('name')->change();
                $table->text('bank_name')->charset('utf8')->collation('utf8_general_ci')->change();
            });

            $tableName = env('DB_PREFIX') . 'accounts';
            DB::statement('UPDATE ' . $tableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}")
            WHERE JSON_VALID(name) = 0;');

            DB::statement('UPDATE ' . $tableName . ' SET `bank_name` = CONCAT("{\"ar\-SA\":\"", bank_name, "\"","\,","\"en\-GB\":\"", bank_name, "\"","\,","\"ko\-KR\":\"", bank_name, "\"","}")
            WHERE JSON_VALID(bank_name) = 0;');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumns('accounts', ['name', 'bank_name'])) {
            Schema::table('accounts', function (Blueprint $table) {
                $table->string('name')->change();
                $table->string('bank_name')->change();
            });
        }
    }
};
