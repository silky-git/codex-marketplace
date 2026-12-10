<?php

namespace Modules\Warehouse\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;

class WarehouseDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

         $this->call(Permissions::class);
        // $this->call("OthersTableSeeder");

        Model::reguard();
    }
}
