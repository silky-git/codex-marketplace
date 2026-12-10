<?php

namespace Modules\Inventory\Database\Seeds;

use App\Abstracts\Model;
use App\Jobs\Common\CreateDashboard;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;

class Dashboards extends Seeder
{
    use Jobs;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $company_id = $this->command->argument('company');

        $this->dispatch(new CreateDashboard([
            'company_id' => $company_id,
            'name' => [
                "en-GB" => trans('inventory::general.name', [], 'en-GB'),
                "ar-SA" => trans('inventory::general.name', [], 'ar-SA'),
                "ko-KR" => trans('inventory::general.name', [], 'ko-KR'),
            ],
            'all_users' => true,
            'default_widgets' => 'inventory',
            'created_from' => 'inventory::seed',
        ]));
    }
}
