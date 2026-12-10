<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;
use App\Models\Kpi\Auth\OperatorRole;
use App\Models\Kpi\Auth\OperatorPermission;

class OperatorRoleSeeder extends Seeder
{
    public function run()
    {
        OperatorRole::withoutEvents(function () {

        $superAdmin = OperatorRole::updateOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Admin',
                'description'  => 'System super administrator role',
                'created_by'   => null, //system role
                'is_system_role' => true, 
            ]
        );

        // Assign ALL permissions
        $superAdmin->permissions()->sync(
            OperatorPermission::pluck('id')->toArray()
        );

        OperatorRole::where('name', '!=', 'super_admin')
            ->update(['is_system_role' => false]);
        });
    }
}
