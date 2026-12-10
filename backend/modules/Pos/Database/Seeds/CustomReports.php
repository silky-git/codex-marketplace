<?php

namespace Modules\Pos\Database\Seeds;

use App\Abstracts\Model;
use App\Jobs\Common\CreateCustomReport;
use App\Models\Common\Report;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;

class CustomReports extends Seeder
{
    use jobs;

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
                'class' => 'Modules\Pos\Reports\V2\EmployeeShiftReport',
                'name' => [
                    'ar-SA' => trans('pos::general.employee_shift_report', [], 'ar-SA'),
                    'en-GB' => trans('pos::general.employee_shift_report', [], 'en-GB'),
                    'ko-KR' => trans('pos::general.employee_shift_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('pos::general.employee_shift_report', [], 'ar-SA'),
                    'en-GB' => trans('pos::general.employee_shift_report', [], 'en-GB'),
                    'ko-KR' => trans('pos::general.employee_shift_report', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Pos\Reports\V2\SalesTransactions',
                'name' => [
                    'ar-SA' => trans('pos::general.sales_transactions_report', [], 'ar-SA'),
                    'en-GB' => trans('pos::general.sales_transactions_report', [], 'en-GB'),
                    'ko-KR' => trans('pos::general.sales_transactions_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('pos::general.sales_transactions_report', [], 'ar-SA'),
                    'en-GB' => trans('pos::general.sales_transactions_report', [], 'en-GB'),
                    'ko-KR' => trans('pos::general.sales_transactions_report', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ],



        ];

        foreach ($rows as $row) {
            $row['created_from'] = 'pos::seed';

            $this->dispatch(new CreateCustomReport($row));
        }
    }
}
