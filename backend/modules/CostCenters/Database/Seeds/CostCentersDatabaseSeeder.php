<?php

namespace Modules\CostCenters\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;

class CostCentersDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(Reports::class);

        Model::reguard();
    }
}
