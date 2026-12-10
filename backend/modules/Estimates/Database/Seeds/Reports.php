<?php

namespace Modules\Estimates\Database\Seeds;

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

    private function create()
    {
        $company_id = $this->command->argument('company');

        $rows = [
            [
                'company_id' => $company_id,
                'class' => 'Modules\Estimates\Reports\EstimateSummary',
                'name' => [
                    'ar-SA' => trans_choice('estimates::general.estimates', 2, [], 'ar-SA'),
                    'en-GB' => trans_choice('estimates::general.estimates', 2, [], 'en-GB'),
                    'ko-KR' => trans_choice('estimates::general.estimates', 2, [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('estimates::general.description', [], 'ar-SA'),
                    'en-GB' => trans('estimates::general.description', [], 'en-GB'),
                    'ko-KR' => trans('estimates::general.description', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'category', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
        ];

        foreach ($rows as $row) {
            Report::create($row);
        }
    }
}
