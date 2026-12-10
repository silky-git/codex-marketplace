<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        if (Schema::hasColumn('currencies', 'name')) {
            Schema::table('currencies', function (Blueprint $table) {
                $table->text('name')->change();
                $table->text('symbol')->change();
            });

            $tableName = env('DB_PREFIX') . 'currencies';
            DB::statement('UPDATE ' . $tableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}")
            WHERE JSON_VALID(name) = 0;');

            DB::statement('UPDATE ' . $tableName . ' SET `symbol` = CONCAT("{\"ar\-SA\":\"", symbol, "\"","\,","\"en\-GB\":\"", symbol, "\"","\,","\"ko\-KR\":\"", symbol, "\"","}")
            WHERE JSON_VALID(symbol) = 0;');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('currencies', 'name')) {
            Schema::table('currencies', function (Blueprint $table) {
                $table->string('name')->change();
                $table->string('symbol')->change();
            });
        }
    }
};
