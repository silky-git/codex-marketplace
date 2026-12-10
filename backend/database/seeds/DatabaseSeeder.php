<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;
use Database\Seeds\OperatorPermissionSeeder;
use Database\Seeds\OperatorRoleSeeder;
use Database\Seeds\PaymentMethodSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(SuperAdminUser::class);
        $this->call([
            OperatorPermissionSeeder::class,
            OperatorRoleSeeder::class,
        ]);
        $this->call([PaymentMethodSeeder::class,]);

    }
}
