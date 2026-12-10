<?php

namespace Modules\Pos\Database\Seeds;

use Illuminate\Database\Seeder;
use Modules\Pos\Database\Seeds\CustomReports;

class PosDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(Permissions::class);
        $this->call(Accounts::class);
        $this->call(Categories::class);
        $this->call(Contacts::class);
        $this->call(Settings::class);
        $this->call(EmailTemplates::class);
        $this->call(Reports::class);
        $this->call(CustomReports::class);

    }
}
