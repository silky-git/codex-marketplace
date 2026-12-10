<?php

namespace Modules\VendorStatement\Database\Seeds;

use Illuminate\Database\Seeder;
use Modules\VendorStatement\Database\Seeds\Permissions;
use Modules\VendorStatement\Database\Seeds\EmailTemplates;

class Install extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(Permissions::class);
        $this->call(EmailTemplates::class);
    }
}
