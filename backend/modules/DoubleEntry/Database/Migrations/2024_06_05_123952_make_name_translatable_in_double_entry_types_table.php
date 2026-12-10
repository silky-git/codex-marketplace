<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeNameTranslatableInDoubleEntryTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumns('double_entry_types', ['name'])) {
            Schema::table('double_entry_types', function (Blueprint $table) {
                $table->text('name')->change();
            });

            $tableName = env('DB_PREFIX') . 'double_entry_types';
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
        if (Schema::hasColumns('double_entry_types', ['name'])) {
            Schema::table('double_entry_types', function (Blueprint $table) {
                $table->string('name')->change();
            });
        }
    }
}
