<?php

namespace Modules\Employees\Database\Seeds;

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
                "en-GB" => trans('employees::general.hr',[],'en-GB'),
                "ar-SA" => trans('employees::general.hr',[],'ar-SA'),
                "ko-KR" => trans('employees::general.hr',[],'ko-KR'),
            ],
            'all_users' => true,
        ]));
    }
}
