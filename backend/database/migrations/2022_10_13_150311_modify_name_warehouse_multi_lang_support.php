<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumns('inventory_warehouses', ['name'])) {
            Schema::table('inventory_warehouses', function (Blueprint $table) {
                $table->text('name')->change();
                $table->text('description')->charset('utf8')->collation('utf8_general_ci')->change();
            });

            $tableName = env('DB_PREFIX') . 'inventory_warehouses';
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
};
