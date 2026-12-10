<?php

namespace Modules\Assets\Database\Seeds;

use Illuminate\Database\Seeder;

class AssetsDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(Categories::class);
        $this->call(EmailTemplates::class);
    }
}
