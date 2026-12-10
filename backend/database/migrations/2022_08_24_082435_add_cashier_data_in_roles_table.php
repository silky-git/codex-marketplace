<?php

use App\Models\Auth\Role;
use App\Models\Common\Company;
use Database\Seeds\Permissions;
use Illuminate\Support\Facades\Artisan;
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
       $companies = Company::with('roles', 'users')
       ->select('id')
       ->get();

       $companies->each(function($company) {
            if(blank($company->roles)) {
                Artisan::call(
                    'company:seed',
                    [
                        'company' => $company->id,
                        '--class' => Permissions::class,
                    ]
                );

                $companyRoles = Role::where('company_id', $company->id)->get();
                $companyUsers = $company->users;
                foreach ($companyUsers as $user) {
                    if($user->hasRole('cashier')) {
                        $user->attachRole($companyRoles->where('name', 'cashier')->first()->id);
                    }
                }
            }
       });

       Role::whereNull('company_id')->delete();
    }
};
