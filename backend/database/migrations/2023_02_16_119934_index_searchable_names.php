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

        // if (Schema::hasTable('accounts')) {

        //     Schema::table('accounts', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         $toIndex = ['name', 'enabled', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('addresses')) {

        //     Schema::table('addresses', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'city_id', 'defult'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('admins')) {

        //     Schema::table('admins', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'username', 'email', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('admin_roles')) {

        //     Schema::table('admin_roles', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['admin_id', 'role_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('assets_allotments')) {

        //     Schema::table('assets_allotments', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('assets_assets')) {

        //     Schema::table('assets_assets', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'serial_number', 'bill_id', 'period', 'period_duration'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('bin_locations')) {

        //     Schema::table('bin_locations', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['is_active'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('budgeted_amounts')) {

        //     Schema::table('budgeted_amounts', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'budget_id', 'account_id', 'start_date', 'end_date'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('budgets')) {

        //     Schema::table('budgets', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'name', 'period', 'financial_year'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('cash_registers')) {

        //     Schema::table('cash_registers', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status', 'warehouse_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('cash_register_transactions')) {

        //     Schema::table('cash_register_transactions', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('categories')) {

        //     Schema::table('categories', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'type', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('cities')) {

        //     Schema::table('cities', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'latitude', 'longitude', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('companies')) {

        //     Schema::table('companies', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['domain', 'enabled', 'city_id', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        if (Schema::hasTable('company_subscriptions')) {

            Schema::table('company_subscriptions', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['company_id', 'plan_id', 'enabled', 'start_date', 'end_date'];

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


        // if (Schema::hasTable('contacts')) {

        //     Schema::table('contacts', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['email', 'tax_number', 'user_id', 'enabled', 'zip_code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('cost_centers_accounts')) {

        //     Schema::table('cost_centers_accounts', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'code', 'parent_id', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('cost_center_ledger')) {

        //     Schema::table('cost_center_ledger', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['cost_center_id', 'ledgerable_type', 'ledgerable_id', 'entry_type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('countries')) {

        //     Schema::table('countries', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'short_name', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credits_transactions')) {

        //     Schema::table('credits_transactions', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credit_notes')) {

        //     Schema::table('credit_notes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status', 'category_id', 'contact_id', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credit_note_histories')) {

        //     Schema::table('credit_note_histories', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credit_note_items')) {

        //     Schema::table('credit_note_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_id', 'name', 'sku', 'discount_type', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credit_note_item_taxes')) {

        //     Schema::table('credit_note_item_taxes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['credit_note_item_id', 'tax_id', 'name', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('credit_note_totals')) {

        //     Schema::table('credit_note_totals', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['code', 'name', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('currencies')) {

        //     Schema::table('currencies', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'enabled', 'code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('customer_groups')) {

        //     Schema::table('customer_groups', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('custom_fields_fields')) {

        //     Schema::table('custom_fields_fields', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'type_id', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('custom_fields_field_locations')) {

        //     Schema::table('custom_fields_field_locations', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['field_id', 'location_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('custom_fields_field_type_options')) {

        //     Schema::table('custom_fields_field_type_options', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['field_id', 'type_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('custom_fields_field_values')) {

        //     Schema::table('custom_fields_field_values', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['type_id', 'type', 'location_id', 'model_type', 'model_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('custom_fields_locations')) {

        //     Schema::table('custom_fields_locations', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('custom_fields_types')) {

        //     Schema::table('custom_fields_types', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('dashboards')) {

        //     Schema::table('dashboards', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('debit_notes')) {

        //     Schema::table('debit_notes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status', 'category_id', 'contact_id', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('debit_note_histories')) {

        //     Schema::table('debit_note_histories', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('debit_note_items')) {

        //     Schema::table('debit_note_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_id', 'name', 'sku', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('debit_note_item_taxes')) {

        //     Schema::table('debit_note_item_taxes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['debit_note_item_id', 'tax_id', 'name', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('debit_note_totals')) {

        //     Schema::table('debit_note_totals', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['code', 'name', 'ready_to_be_pruned'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        if (Schema::hasTable('documents')) {

            Schema::table('documents', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['order_number', 'status', 'due_at', 'category_id', 'contact_id', 'parent_id', 'document_number'];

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

        // if (Schema::hasTable('document_fulfillments')) {

        //     Schema::table('document_fulfillments', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'warehouse_id', 'document_id', 'name', 'assigned_user_id', 'tracking_number'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('document_fulfillment_comments')) {

        //     Schema::table('document_fulfillment_comments', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_fulfillment_id', 'commented_by'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('document_fulfillment_items')) {

        //     Schema::table('document_fulfillment_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_fulfillment_id', 'document_item_id', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('document_fulfillment_timelines')) {

        //     Schema::table('document_fulfillment_timelines', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_fulfillment_id', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('document_histories')) {

        //     Schema::table('document_histories', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        if (Schema::hasTable('document_items')) {

            Schema::table('document_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['item_id', 'name', 'sku'];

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

        // if (Schema::hasTable('document_item_taxes')) {

        //     Schema::table('document_item_taxes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['tax_id', 'name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('document_totals')) {

        //     Schema::table('document_totals', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('double_entry_accounts')) {

        //     Schema::table('double_entry_accounts', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('double_entry_account_bank')) {

        //     Schema::table('double_entry_account_bank', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['account_id', 'bank_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('double_entry_account_item')) {

        //     Schema::table('double_entry_account_item', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['account_id', 'item_id', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('double_entry_account_tax')) {

        //     Schema::table('double_entry_account_tax', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['account_id', 'tax_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('double_entry_classes')) {

        //     Schema::table('double_entry_classes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('double_entry_journals')) {

        //     Schema::table('double_entry_journals', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['journal_number'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('double_entry_types')) {

        //     Schema::table('double_entry_types', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('email_templates')) {

        //     Schema::table('email_templates', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('employees_departments')) {

        //     Schema::table('employees_departments', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['manager_id', 'parent_id', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('employees_employees')) {

        //     Schema::table('employees_employees', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['department_id', 'bank_account_number'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('estimates')) {

        //     Schema::table('estimates', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['category_id', 'estimate_number', 'status', 'contact_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('estimates_extra_parameters')) {

        //     Schema::table('estimates_extra_parameters', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'expire_at'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('estimate_items')) {

        //     Schema::table('estimate_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['estimate_id', 'item_id', 'name', 'sku'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('estimate_item_taxes')) {

        //     Schema::table('estimate_item_taxes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['estimate_id', 'estimate_item_id', 'tax_id', 'name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('estimate_totals')) {

        //     Schema::table('estimate_totals', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['estimate_id', 'code', 'name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('expenses_approver_employee')) {

        //     Schema::table('expenses_approver_employee', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_id', 'user_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('extra_subscriptions')) {

        //     Schema::table('extra_subscriptions', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'subscription_id', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('firewall_logs')) {

        //     Schema::table('firewall_logs', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['user_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('fulfillment_pack_units')) {

        //     Schema::table('fulfillment_pack_units', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_fulfillment_id', 'name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('fulfillment_pack_unit_items')) {

        //     Schema::table('fulfillment_pack_unit_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_fulfillment_id', 'fulfillment_pack_unit_id', 'document_fulfillment_item_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_adjustments')) {

        //     Schema::table('inventory_adjustments', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['warehouse_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        if (Schema::hasTable('inventory_adjustment_items')) {

            Schema::table('inventory_adjustment_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['adjustment_id', 'item_id'];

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

        if (Schema::hasTable('inventory_bill_items')) {

            Schema::table('inventory_bill_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['bill_id', 'item_id', 'warehouse_id'];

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

        if (Schema::hasTable('inventory_document_items')) {

            Schema::table('inventory_document_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['document_id', 'item_id', 'warehouse_id', 'document_item_id', 'type'];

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

        if (Schema::hasTable('inventory_histories')) {

            Schema::table('inventory_histories', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['user_id', 'item_id', 'warehouse_id'];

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

        if (Schema::hasTable('inventory_invoice_items')) {

            Schema::table('inventory_invoice_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['invoice_id', 'item_id', 'warehouse_id'];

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

        if (Schema::hasTable('inventory_items')) {

            Schema::table('inventory_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['item_id', 'barcode', 'vendor_id', 'sku', 'warehouse_id', 'default_warehouse'];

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

        // if (Schema::hasTable('inventory_item_groups')) {

        //     Schema::table('inventory_item_groups', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'category_id', 'marketplace_category_id', 'tax_id', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_item_group_items')) {

        //     Schema::table('inventory_item_group_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_id', 'item_group_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_item_group_variants')) {

        //     Schema::table('inventory_item_group_variants', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_group_id', 'variant_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_item_group_variant_items')) {

        //     Schema::table('inventory_item_group_variant_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_id', 'variant_id', 'variant_value_id', 'item_group_id', 'item_group_variant_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_item_group_variant_values')) {

        //     Schema::table('inventory_item_group_variant_values', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_group_id', 'item_group_variant_id', 'variant_id', 'variant_value_id', 'item_id', 'item_group_item_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_manufacturers')) {

        //     Schema::table('inventory_manufacturers', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'enabled'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_manufacturer_items')) {

        //     Schema::table('inventory_manufacturer_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['manufacturer_id', 'item_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('inventory_manufacturer_vendors')) {

        //     Schema::table('inventory_manufacturer_vendors', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['manufacturer_id', 'vendor_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        if (Schema::hasTable('inventory_transfer_orders')) {

            Schema::table('inventory_transfer_orders', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['item_id', 'source_warehouse_id', 'destination_warehouse_id', 'transfer_order_number', 'status'];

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

        if (Schema::hasTable('inventory_transfer_order_histories')) {

            Schema::table('inventory_transfer_order_histories', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['transfer_order_id', 'status'];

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

        if (Schema::hasTable('inventory_transfer_order_items')) {

            Schema::table('inventory_transfer_order_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['transfer_order_id', 'item_id'];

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

        if (Schema::hasTable('inventory_variants')) {

            Schema::table('inventory_variants', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['name', 'type', 'enabled'];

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

        if (Schema::hasTable('inventory_variant_values')) {

            Schema::table('inventory_variant_values', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['variant_id', 'name'];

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

        if (Schema::hasTable('inventory_warehouses')) {

            Schema::table('inventory_warehouses', function (Blueprint $table) {
                $table->string('name', 500)->change();

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['name', 'enabled', 'country', 'city', 'email', 'phone'];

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

        if (Schema::hasTable('inventory_warehouse_items')) {

            Schema::table('inventory_warehouse_items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['warehouse_id', 'item_id'];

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

        if (Schema::hasTable('items')) {

            Schema::table('items', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['name', 'sku', 'type', 'category_id', 'enabled', 'marketplace_category_id'];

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

        // if (Schema::hasTable('item_order')) {

        //     Schema::table('item_order', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['order_id', 'item_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        if (Schema::hasTable('item_taxes')) {

            Schema::table('item_taxes', function (Blueprint $table) {

                $schema = Schema::getConnection()->getDoctrineSchemaManager();

                $indexes = $schema->listTableIndexes($table->getTable());

                // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

                $toIndex = ['tax_id'];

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

        // if (Schema::hasTable('marketplace_categories')) {

        //     Schema::table('marketplace_categories', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('orders')) {

        //     Schema::table('orders', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'billing_email', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payment_gateway_responses')) {

        //     Schema::table('payment_gateway_responses', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['merchant_id', 'cart_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_employees')) {

        //     Schema::table('payroll_employees', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['position_id', 'bank_account_number'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_employee_benefits')) {

        //     Schema::table('payroll_employee_benefits', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_id', 'type', 'from_date', 'to_date', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_employee_deductions')) {

        //     Schema::table('payroll_employee_deductions', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_id', 'type', 'from_date', 'to_date', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_pay_calendars')) {

        //     Schema::table('payroll_pay_calendars', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_pay_calendar_employees')) {

        //     Schema::table('payroll_pay_calendar_employees', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['pay_calendar_id', 'employee_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_run_payrolls')) {

        //     Schema::table('payroll_run_payrolls', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['payment_id', 'pay_calendar_id', 'category_id', 'account_id', 'status'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_run_payroll_employees')) {

        //     Schema::table('payroll_run_payroll_employees', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_id', 'pay_calendar_id', 'run_payroll_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_run_payroll_employee_benefits')) {

        //     Schema::table('payroll_run_payroll_employee_benefits', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['employee_id', 'employee_benefit_id', 'pay_calendar_id', 'run_payroll_id', 'type'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('payroll_setting_pay_items')) {

        //     Schema::table('payroll_setting_pay_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id', 'code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('reconciliations')) {

        //     Schema::table('reconciliations', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['account_id', 'started_at', 'ended_at'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('reports')) {

        //     Schema::table('reports', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('salesperson_documents')) {

        //     Schema::table('salesperson_documents', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_id', 'employee_id', 'position_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('sales_purchase_orders_documents')) {

        //     Schema::table('sales_purchase_orders_documents', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('sales_purchase_orders_purchase_extra_parameters')) {

        //     Schema::table('sales_purchase_orders_purchase_extra_parameters', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('sales_purchase_orders_sales_extra_parameters')) {

        //     Schema::table('sales_purchase_orders_sales_extra_parameters', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('salla_accounting')) {

        //     Schema::table('salla_accounting', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['merchant_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('salla_accounting_items')) {

        //     Schema::table('salla_accounting_items', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['item_id', 'salla_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }


        // if (Schema::hasTable('sessions')) {

        //     Schema::table('sessions', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['user_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('subscription_plans')) {

        //     Schema::table('subscription_plans', function (Blueprint $table) {
        //         $table->string('name', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('taxes')) {

        //     Schema::table('taxes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'type', 'enabled', 'rate'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('transfers')) {

        //     Schema::table('transfers', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['expense_transaction_id', 'income_transaction_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('users')) {

        //     Schema::table('users', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'enabled', 'phone', 'email'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('user_codes')) {

        //     Schema::table('user_codes', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['user_id', 'code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('user_companies')) {

        //     Schema::table('user_companies', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['company_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('user_dashboards')) {

        //     Schema::table('user_dashboards', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['dashboard_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('user_invitations')) {

        //     Schema::table('user_invitations', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['user_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('user_verify_tokens')) {

        //     Schema::table('user_verify_tokens', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['user_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('warehouse_zones')) {

        //     Schema::table('warehouse_zones', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['name', 'code'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('widgets')) {

        //     Schema::table('widgets', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['created_from'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('zid_accounting')) {

        //     Schema::table('zid_accounting', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['store_id'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('transactions')) {

        //     Schema::table('transactions', function (Blueprint $table) {
        //         $table->string('description', 500)->change();

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['number', 'description'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }

        // if (Schema::hasTable('revenues')) {

        //     Schema::table('revenues', function (Blueprint $table) {

        //         $schema = Schema::getConnection()->getDoctrineSchemaManager();

        //         $indexes = $schema->listTableIndexes($table->getTable());

        //         // $indexes = DB::select(DB::raw('SHOW INDEX from ' . $table->getTable() ));

        //         $toIndex = ['document_number', 'order_number', 'contact_name', 'contact_email', 'contact_phone'];

        //         $columns = array();

        //         foreach ($indexes as $index) {
        //             $columns = array_merge($columns, $index->getColumns());
        //         }

        //         $columns = array_unique($columns);

        //         foreach ($toIndex as $index) {
        //             if (!in_array($index, $columns)) {
        //                 $table->index($index);
        //             }
        //         }
        //     });
        // }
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
