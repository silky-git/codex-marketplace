<?php

namespace Modules\Expenses\Database\Seeds;

use App\Abstracts\Model;
use App\Traits\Permissions as Helper;
use Illuminate\Database\Seeder;

class Permissions extends Seeder
{
    use Helper;

    const ALIAS = 'expenses';

    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $this->attachPermissionsToAdminRoles([
            self::ALIAS . '-expenses'               => 'r',
            self::ALIAS . '-expense-claims'         => 'c,r,u,d',
            self::ALIAS . '-settings'               => 'r,u',
            self::ALIAS . '-approve-expense-claims' => 'u',
            self::ALIAS . '-paid-expense-claims'    => 'u',
        ]);

        $employee_permissions = [
            'employee' => [
                self::ALIAS . '-expenses'                                      => 'r',
                self::ALIAS . '-expense-claims'                                => 'c,r,u,d',
                self::ALIAS . '-widgets-expense-claims-approved'               => 'r',
                self::ALIAS . '-widgets-expense-claims-opened'                 => 'r',
                self::ALIAS . '-widgets-expense-claims-paid'                   => 'r',
                self::ALIAS . '-widgets-payments-amount-received-for-claims'   => 'r',
                self::ALIAS . '-widgets-payments-amount-to-be-paid-for-claims' => 'r',
                self::ALIAS . '-widgets-payments-received-for-claims'          => 'r',
                self::ALIAS . '-widgets-total-claims-amount'                   => 'r',
            ],
        ];

        $this->attachPermissionsByRoleNames($employee_permissions);
    }
}
