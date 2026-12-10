<?php

use App\Models\Auth\User;
use App\Models\Common\Company;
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
        //check if table exists
        if (Schema::hasTable('user_companies')) {
            DB::beginTransaction();


            try {
                DB::table('user_companies')->get()->each(function ($row) {
                    DB::table("inventory_warehouses")->where("company_id", $row->company_id)->get()->each(function ($warehouse) use ($row) {
                        DB::table("user_warehouse")->insert([
                            "user_id" => $row->user_id,
                            "warehouse_id" => $warehouse->id,
                            "company_id" => $row->company_id,
                        ]);
                    });
                });
                DB::commit();
                // all good
            } catch (\Exception $e) {
                DB::rollback();
                // something went wrong
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user', function (Blueprint $table) {
            //
        });
    }
};
