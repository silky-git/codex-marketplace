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
    //    $companies = Company::doesntHave('roles')
    //    ->select('id');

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
                    if($user->hasRole('admin')) {
                        $user->attachRole($companyRoles->where('name', 'admin')->first()->id);
                    }elseif($user->hasRole('manager')) {
                        $user->attachRole($companyRoles->where('name', 'manager')->first()->id);
                    }elseif($user->hasRole('accountant')) {
                        $user->attachRole($companyRoles->where('name', 'accountant')->first()->id);
                    }else{
                        $user->attachRole($companyRoles->where('name', 'customer')->first()->id);
                    }
                }
            }
       });

       Role::whereNull('company_id')->delete();
    }
};
