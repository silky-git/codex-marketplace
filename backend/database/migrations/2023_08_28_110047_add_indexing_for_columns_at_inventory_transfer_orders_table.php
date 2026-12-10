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
        if (Schema::hasTable('inventory_transfer_orders')) {

            Schema::table('inventory_transfer_orders', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                $toIndex = ['company_id', 'item_id', 'transfer_quantity', 'deleted_at'];

                $columns = array();

                foreach ($indexes as $index) {
                    $columns = array_merge($columns, $index->getColumns());
                }

                $columns = array_unique($columns);

                foreach ($toIndex as $index) {
                    if (!in_array($index, $columns)) {
                        $table->index($index);
                    }
                }
            });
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
