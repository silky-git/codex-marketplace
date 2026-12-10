<?php

namespace Modules\Expenses\Database\Seeds;

use Illuminate\Database\Seeder;

class ExpensesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(Widgets::class);
        $this->call(Permissions::class);
        $this->call(EmailTemplates::class);
    }
}
