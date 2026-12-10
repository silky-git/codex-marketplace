<?php

namespace Modules\Marketplace\Database\Seeds;

use App\Abstracts\Model;
use App\Traits\Permissions as Helper;
use Illuminate\Database\Seeder;

class Permissions extends Seeder
{
    use Helper;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $rows = [
            'vendor' => [
                'admin-panel' => 'r',
                'api' => 'r',
                'auth-profile' => 'r,u',
                'common-companies' => 'r,u',
                'modules-home' => 'r',
                'modules-item' => 'c,r,u,d',
                'modules-my' => 'r',
                'modules-tiles' => 'r',
                'notifications' => 'r,u',
                'settings-company' => 'r,u',
                'settings-currencies' => 'c,r,u,d',
                'settings-defaults' => 'r,u',
                'settings-email-templates' => 'r,u',
                'settings-localisation' => 'r,u',
                'settings-modules' => 'r,u',
                'sales-customers' => 'c,r,u,d',
                'sales-invoices' => 'c,r,u,d',
                'sales-purchase-orders-sales-orders' => 'c,r,u,d',
                'estimates-estimates' => 'c,r,u,d',
                'common-items' => 'c,r,u,d',
                'common-import' => 'c',
                'common-dashboards' => 'c,r,u,d',
                'settings-taxes' => 'c,r,u,d',
                'vendor-orders' => 'c,r,u,d',
            ],
        ];

        $this->attachPermissionsByRoleNames($rows);
    }
}
