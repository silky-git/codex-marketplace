<?php

namespace Modules\Payroll\Database\Seeds;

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
                'class' => 'Modules\Payroll\Reports\EmployeeSummary',
                'name' => [
                    'ar-SA' => trans('payroll::general.employee_summary', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.employee_summary', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.employee_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('payroll::general.description_employee_summary', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.description_employee_summary', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.description_employee_summary', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'employee', 'period' => 'quarterly'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Payroll\Reports\EmployeeDetailed',
                'name' => [
                    'ar-SA' => trans('payroll::general.employee_detailed', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.employee_detailed', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.employee_detailed', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('payroll::general.description_employee_detailed', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.description_employee_detailed', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.description_employee_detailed', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'employee', 'period' => 'quarterly'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\ExpenseSummary',
                'name' => [
                    'ar-SA' => trans('payroll::general.expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.expense_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('payroll::general.description_expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('payroll::general.description_expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('payroll::general.description_expense_summary', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'employee', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
        ];

        foreach ($rows as $row) {
            Report::create($row);
        }
    }
}
