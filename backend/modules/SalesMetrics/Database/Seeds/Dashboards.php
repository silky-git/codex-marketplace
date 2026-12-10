<?php

namespace Modules\SalesMetrics\Database\Seeds;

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
                "en-GB" => trans('sales-metrics::general.name',[],'en-GB'),
                "ar-SA" => trans('sales-metrics::general.name',[],'ar-SA'),
                "ko-KR" => trans('sales-metrics::general.name',[],'ko-KR'),
            ],
            'all_users' => true,
            'default_widgets' => 'sales-metrics',
        ]));
    }
}
