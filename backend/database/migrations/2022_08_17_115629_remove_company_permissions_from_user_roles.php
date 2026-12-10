<?php

use App\Models\Auth\Role;
use App\Models\Auth\Permission;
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
       $createCompanyPermission = Permission::where('name', 'create-common-companies')->first();
    //    $readCompanyPermission = Permission::where('name', 'read-common-companies')->first();
    //    $updateCompanyPermission = Permission::where('name', 'update-common-companies')->first();
    //    $deleteCompanyPermission = Permission::where('name', 'delete-common-companies')->first();

       if(!blank($createCompanyPermission)) {
            $roles = Role::all();

            $roles->each(function($role) use($createCompanyPermission) {
                    $role->detachPermissions([$createCompanyPermission]);
            });
       }
    }
};
