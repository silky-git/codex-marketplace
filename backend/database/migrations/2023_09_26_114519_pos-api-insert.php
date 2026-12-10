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
        $permissions = [
            'create-pos-api-products',
            'read-pos-api-products',
            'update-pos-api-products',
            'delete-pos-api-products',
            'create-pos-api-customers',
            'read-pos-api-customers',
            'update-pos-api-customers',
            'delete-pos-api-customers',
            'create-pos-api-return-orders',
            'read-pos-api-return-orders',
            'update-pos-api-return-orders',
            'delete-pos-api-return-orders',
            'create-pos-api-reconcilation',
            'read-pos-api-reconcilation',
            'update-pos-api-reconcilation',
            'delete-pos-api-reconcilation',
            'create-pos-api-reports',
            'read-pos-api-reports',
            'update-pos-api-reports',
            'delete-pos-api-reports',
            'create-pos-api-permissions',
            'read-pos-api-permissions',
            'update-pos-api-permissions',
            'delete-pos-api-permissions',
            'create-pos-api-create-sell',
            'read-pos-api-create-sell',
            'update-pos-api-create-sell',
            'delete-pos-api-create-sell',
            'create-pos-api-instant-order',
            'read-pos-api-instant-order',
            'update-pos-api-instant-order',
            'delete-pos-api-instant-order'
        ];


        // check if permissions firstOrCreate
        foreach ($permissions as $permission) {
            $check = DB::table('permissions')->where('name', $permission)->first();
            if (!$check) {
                $check = DB::table('permissions')->insertGetId([
                    'name' => $permission,
                    "display_name" => ucwords(str_replace('-', ' ', $permission)),
                    "description" => "Permission to " . ucwords(str_replace('-', ' ', $permission)) . " in POS module",
                ]);

                $roles = DB::table('roles')->get();

                $permission_id = is_object($check) ? $check->id : $check;


                foreach ($roles as $role) {
                    $checkRole = DB::table('role_permissions')->where('permission_id', $permission_id)->where('role_id', $role->id)->first();
                    if (!$checkRole) {
                        DB::table('role_permissions')->insert([
                            'permission_id' => $permission_id,
                            'role_id' => $role->id
                        ]);
                    }
                }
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
        //
    }
};
