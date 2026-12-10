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
        if (Schema::hasColumns('contacts', ['name'])) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->text('name')->change();
            });
            //update old data
            $getTableName = env('DB_PREFIX') . 'contacts';
            DB::statement('UPDATE ' . $getTableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}")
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
       
    }
};
