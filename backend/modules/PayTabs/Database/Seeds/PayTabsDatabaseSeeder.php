<?php

namespace Modules\PayTabs\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;

class PayTabsDatabaseSeeder extends Seeder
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
