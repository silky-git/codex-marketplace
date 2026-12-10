<?php

namespace Modules\Warehouse\Database\Seeds;

use App\Abstracts\Model;
use App\Traits\Permissions as Helper;
use Illuminate\Database\Seeder;

class Permissions extends Seeder
{
    use Helper;

    public $alias = 'warehouse';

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
        $this->attachPermissionsToAllRoles([
            $this->alias . '-zones'       => 'c,r,u,d',
            $this->alias . '-shelves'     => 'c,r,u,d',
            $this->alias . '-racks'       => 'c,r,u,d',
            $this->alias . '-bin-location'     => 'c,r,u,d',
            $this->alias . '-bin-location-inventory-items'  => 'r,u',
            $this->alias . '-fulfillment'  => 'c,r,u,d',
        ]);
    }
}
