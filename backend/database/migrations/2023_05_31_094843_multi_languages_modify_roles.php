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
        if (Schema::hasColumns('roles', ['name', 'description'] )) {

            Schema::table('roles', function (Blueprint $table) {

                $table->string('name', 752)->change();
                $table->string('description', 752)->change();
            });

            $tableName = env('DB_PREFIX') . 'roles';

            DB::statement('ALTER Table ' . $tableName . ' ADD CONSTRAINT roles_name_company_id_unique UNIQUE (name, company_id);');
            DB::statement('UPDATE ' . $tableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}") WHERE JSON_VALID(name) = 0;');
            DB::statement('UPDATE ' . $tableName . ' SET `description` = CONCAT("{\"ar\-SA\":\"", description, "\"","\,","\"en\-GB\":\"", description, "\"","\,","\"ko\-KR\":\"", description, "\"","}") WHERE JSON_VALID(description) = 0;');

        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumns('roles', ['name', 'description'] )) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('name', 191)->change();
                $table->string('description', 191)->change();
            });

        }
    }
};
