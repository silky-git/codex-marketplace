<?php

namespace Modules\Marketplace\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;

class MarketplaceDatabaseSeeder extends Seeder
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

        Model::reguard();
    }
}
