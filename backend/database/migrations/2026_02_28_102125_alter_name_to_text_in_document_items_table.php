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
        try {
            Schema::table('document_items', function (Blueprint $table) {
                $table->dropIndex(['name']);
            });
        } catch (\Exception $e) {
        }

        DB::statement('ALTER TABLE document_items MODIFY COLUMN name TEXT');

        DB::statement("
            UPDATE document_items
            SET name = JSON_OBJECT( 'en-GB', name,  'ar-SA', name,'ko-KR', name)
            WHERE JSON_VALID(name) = 0
            AND name IS NOT NULL;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE document_items MODIFY COLUMN name VARCHAR(255)');
    }
};
