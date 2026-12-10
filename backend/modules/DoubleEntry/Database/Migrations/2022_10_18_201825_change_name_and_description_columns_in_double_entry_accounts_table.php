<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ChangeNameAndDescriptionColumnsInDoubleEntryAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumns('double_entry_accounts', ['name', 'description'])) {
            Schema::table('double_entry_accounts', function (Blueprint $table) {
                $table->text('name')->change();
                $table->text('description')->charset('utf8')->collation('utf8_general_ci')->change();
            });

            $tableName = env('DB_PREFIX') . 'double_entry_accounts';
            DB::statement('UPDATE ' . $tableName . ' SET `name` = CONCAT("{\"ar\-SA\":\"", name, "\"","\,","\"en\-GB\":\"", name, "\"","\,","\"ko\-KR\":\"", name, "\"","}")
            WHERE JSON_VALID(name) = 0;');

            DB::statement('UPDATE ' . $tableName . ' SET `description` = CONCAT("{\"ar\-SA\":\"", description, "\"","\,","\"en\-GB\":\"", description, "\"","\,","\"ko\-KR\":\"", description, "\"","}")
            WHERE JSON_VALID(description) = 0;');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumns('double_entry_accounts', ['name', 'description'])) {
            Schema::table('double_entry_accounts', function (Blueprint $table) {
                $table->string('name')->change();
                $table->string('description')->change();
            });
        }
    }
}
