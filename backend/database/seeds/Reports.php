<?php

namespace Database\Seeds;

use App\Traits\Jobs;
use App\Abstracts\Model;
use Illuminate\Http\Request;
use App\Models\Common\Report;
use Illuminate\Database\Seeder;
use App\Jobs\Common\CreateReport;
use App\Jobs\Common\UpdateReport;

class Reports extends Seeder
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

        $rows = [
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\IncomeSummary',
                'name' => [
                    'ar-SA' => trans('reports.income_summary', [], 'ar-SA'),
                    'en-GB' => trans('reports.income_summary', [], 'en-GB'),
                    'ko-KR' => trans('reports.income_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.income', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.income', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.income', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'category', 'period' => 'monthly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\ExpenseSummary',
                'name' => [
                    'ar-SA' => trans('reports.expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('reports.expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('reports.expense_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.expense', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.expense', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.expense', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'category', 'period' => 'monthly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\IncomeExpenseSummary',
                'name' => [
                    'ar-SA' => trans('reports.income_expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('reports.income_expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('reports.income_expense_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.income_expense', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.income_expense', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.income_expense', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'category', 'period' => 'monthly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\ProfitLoss',
                'name' => [
                    'ar-SA' => trans('reports.profit_loss', [], 'ar-SA'),
                    'en-GB' => trans('reports.profit_loss', [], 'en-GB'),
                    'ko-KR' => trans('reports.profit_loss', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.profit_loss', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.profit_loss', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.profit_loss', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'category', 'period' => 'quarterly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\TaxSummary',
                'name' => [
                    'ar-SA' => trans('reports.tax_summary', [], 'ar-SA'),
                    'en-GB' => trans('reports.tax_summary', [], 'en-GB'),
                    'ko-KR' => trans('reports.tax_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.tax', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.tax', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.tax', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'quarterly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\TaxSummaryZip',
                'name' => [
                    'ar-SA' => trans('reports.tax_report', [], 'ar-SA'),
                    'en-GB' => trans('reports.tax_report', [], 'en-GB'),
                    'ko-KR' => trans('reports.tax_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.tax_report_report_by_suppliers_or_customers', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.tax_report_report_by_suppliers_or_customers', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.tax_report_report_by_suppliers_or_customers', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'quarterly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\TaxSummaryGroup',
                'name' => [
                    'ar-SA' => trans('reports.tax_report', [], 'ar-SA'),
                    'en-GB' => trans('reports.tax_report', [], 'en-GB'),
                    'ko-KR' => trans('reports.tax_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('demo.reports.tax_report_report_by_grouped ', [], 'ar-SA'),
                    'en-GB' => trans('demo.reports.tax_report_report_by_grouped ', [], 'en-GB'),
                    'ko-KR' => trans('demo.reports.tax_report_report_by_grouped ', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'quarterly', 'basis' => 'accrual'],
            ]
        ];

        foreach ($rows as $row) {
            $row['created_from'] = 'core::seed';

            $report = Report::where('class', $row['class'])->where('company_id', $row['company_id'])->first();

            if ($report) {
                $request = new Request($row);
                $this->dispatch(new UpdateReport($report,$request));
            } else {
                $this->dispatch(new CreateReport($row));
            }

        }
    }
}
