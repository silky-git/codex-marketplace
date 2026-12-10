<?php

namespace Modules\Salesperson\Database\Seeds;

use Illuminate\Database\Seeder;

class Install extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(Departments::class);
        $this->call(Reports::class);
    }
}
