<?php

namespace Modules\Pos\Database\Seeds;

use App\Abstracts\Model;
use App\Traits\Permissions as Helper;
use Illuminate\Database\Seeder;

class Permissions extends Seeder
{
    use Helper;

    public $alias = 'pos';

    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        // c=create, r=read, u=update, d=delete
        $this->attachPermissionsToAdminRoles([
            $this->alias . '-table' => 'r',
            $this->alias . '-scan-mode' => 'r',
            $this->alias . '-suspend' => 'r',
            $this->alias . '-price-inquiry' => 'r',
            $this->alias . '-manage-item' => 'c,r,u,d',

            $this->alias . '-main' => 'r',
            $this->alias . '-settings' => 'r,u',
            $this->alias . '-orders' => 'c,r,u,d',
            $this->alias . '-shift' => 'c,r,u,d',
            $this->alias . '-promotions' => 'c,r,u,d',
            $this->alias . '-reports' => 'c,r,u,d',
            $this->alias . '-api-products' => 'c,r,u,d',
            $this->alias . '-api-customers' => 'c,r,u,d',
            $this->alias . '-api-return-orders' => 'c,r,u,d',
            $this->alias . '-api-reconcilation' => 'c,r,u,d',
            $this->alias . '-api-reports' => 'c,r,u,d',
            $this->alias . '-api-permissions' => 'c,r,u,d',
            $this->alias . '-api-create-sell' => 'c,r,u,d',
            $this->alias . '-api-instant-order' => 'c,r,u,d',

        ]);
    }
}
