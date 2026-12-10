<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ModifyItemNameMultiLangSupport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumns('items', ['name'])) {
            Schema::table('items', function (Blueprint $table) {
                $table->text('name')->change();
            });

            $tableName = env('DB_PREFIX') . 'items';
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
        //
    }
}
