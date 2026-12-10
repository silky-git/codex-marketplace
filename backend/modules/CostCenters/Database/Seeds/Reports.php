<?php

namespace Modules\CostCenters\Database\Seeds;


use App\Abstracts\Model;
use App\Models\Common\Report;
use Illuminate\Database\Seeder;

class Reports extends Seeder
{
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

    /**
     * Creates pre-defined reports for the chart of accounts.
     *
     * @return void
     */
    private function create()
    {
        // $company_id =  1;
        $company_id = $this->command->argument('company');
        company($company_id)->makeCurrent();


        $rows = [
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\CostCenters\Reports\CostCenter',
                    'name' => [
                        'ar-SA' => trans_choice('cost-centers::general.cost_centers', 2, [], 'ar-SA'),
                        'en-GB' => trans_choice('cost-centers::general.cost_centers', 2, [], 'en-GB'),
                        'ko-KR' => trans_choice('cost-centers::general.cost_centers', 2, [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('cost-centers::general.report_description', [], 'ar-SA'),
                        'en-GB' => trans('cost-centers::general.report_description', [], 'en-GB'),
                        'ko-KR' => trans('cost-centers::general.report_description', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual']
                ],
            ],
        ];

        foreach ($rows as $row) {
            $row[1]['created_from'] = 'cost-centers::seed';

            Report::firstOrCreate($row[0], $row[1]);
        }
    }
}
