<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Modules\Marketplace\Database\Seeds\Permissions as VendorPermissions;

class Company extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(Settings::class);
        $this->call(Accounts::class);
        $this->call(Categories::class);
        $this->call(Currencies::class);
        $this->call(EmailTemplates::class);
        $this->call(Modules::class);
        $this->call(Reports::class);
        $this->call(ViewDocumentStock::class);

        if($this->command->argument('type') == 'business') {
            $this->call(Permissions::class);
        }else { //vendor comapny seeders
            $this->call(VendorPermissions::class);

            Artisan::call('module:install', [
                'alias'     => 'marketplace',
                'company'   => $this->command->argument('company'),
            ]);

            Artisan::call('module:install', [
                'alias'     => 'inventory',
                'company'   => $this->command->argument('company'),
            ]);


            Artisan::call('module:install', [
                'alias'     => 'sales-purchase-orders',
                'company'   => $this->command->argument('company'),
            ]);

            Artisan::call('module:install', [
                'alias'     => 'warehouse',
                'company'   => $this->command->argument('company'),
            ]);

        }
    }
}
