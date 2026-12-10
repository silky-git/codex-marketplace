<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumns('categories', ['name'])) {
        Schema::table('categories', function (Blueprint $table) {
            $table->text('name')->charset('utf8')->collation('utf8_general_ci')->change();
        });

            $tableName = env('DB_PREFIX') . 'categories';
            DB::statement('UPDATE ' . $tableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}")
            WHERE JSON_VALID(name) = 0;');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumns('categories', ['name'])) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('name')->change();
            });
        }
    }
};
