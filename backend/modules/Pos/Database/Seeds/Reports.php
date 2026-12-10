<?php

namespace Modules\Pos\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;
use App\Models\Common\Report;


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
        $company_id = $this->command->argument('company');

        $rows = [
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\Pos\Reports\ShiftReports',
                    'name' => [
                        'ar-SA' => trans('pos::cash-register.name', [], 'ar-SA'),
                        'en-GB' => trans('pos::cash-register.name', [], 'en-GB'),
                        'ko-KR' => trans('pos::cash-register.name', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('pos::cash-register.description', [], 'ar-SA'),
                        'en-GB' => trans('pos::cash-register.description', [], 'en-GB'),
                        'ko-KR' => trans('pos::cash-register.description', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],


        ];

        foreach ($rows as $row) {
            $row[1]['created_from'] = 'pos::seed';

            Report::firstOrCreate($row[0], $row[1]);
        }


    }

}
