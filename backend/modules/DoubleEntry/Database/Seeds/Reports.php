<?php

namespace Modules\DoubleEntry\Database\Seeds;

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
        $company_id = $this->command->argument('company');

        $rows = [
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\DoubleEntry\Reports\GeneralLedger',
                    'name' => [
                        'ar-SA' => trans('double-entry::general.general_ledger', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::general.general_ledger', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::general.general_ledger', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.general_ledger', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.general_ledger', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.general_ledger', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\DoubleEntry\Reports\JournalReport',
                    'name' => [
                        'ar-SA' => trans_choice('double-entry::general.journals', 1, [], 'ar-SA') . ' ' . trans_choice('double-entry::general.entries', 2, [], 'ar-SA'),
                        'en-GB' => trans_choice('double-entry::general.journals', 1, [], 'en-GB') . ' ' . trans_choice('double-entry::general.entries', 2, [], 'en-GB'),
                        'ko-KR' => trans_choice('double-entry::general.journals', 1, [], 'ko-KR') . ' ' . trans_choice('double-entry::general.entries', 2, [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.journal_report', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.journal_report', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.journal_report', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\DoubleEntry\Reports\BalanceSheet',
                    'name' => [
                        'ar-SA' => trans('double-entry::general.balance_sheet', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::general.balance_sheet', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::general.balance_sheet', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.balance_sheet', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.balance_sheet', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.balance_sheet', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\DoubleEntry\Reports\TrialBalance',
                    'name' => [
                        'ar-SA' => trans('double-entry::general.trial_balance', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::general.trial_balance', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::general.trial_balance', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.trial_balance', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.trial_balance', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.trial_balance', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'App\Reports\IncomeSummary',
                    'name' => [
                        'ar-SA' => trans('double-entry::demo.reports.name.income_summary', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.name.income_summary', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.name.income_summary', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.income_summary', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.income_summary', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.income_summary', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['group' => 'de_account', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'App\Reports\ExpenseSummary',
                    'name' => [
                        'ar-SA' => trans('double-entry::demo.reports.name.expense_summary', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.name.expense_summary', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.name.expense_summary', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.expense_summary', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.expense_summary', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.expense_summary', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['group' => 'de_account', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'App\Reports\IncomeExpenseSummary',
                    'name' => [
                        'ar-SA' => trans('double-entry::demo.reports.name.income_expense', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.name.income_expense', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.name.income_expense', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.income_expense', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.income_expense', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.income_expense', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['group' => 'de_account', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'App\Reports\ProfitLoss',
                    'name' => [
                        'ar-SA' => trans('double-entry::demo.reports.name.profit_loss', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.name.profit_loss', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.name.profit_loss', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.profit_loss', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.profit_loss', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.profit_loss', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['group' => 'de_account', 'period' => 'quarterly', 'basis' => 'accrual'],
                ],
            ],
            [
                [
                    'company_id' => $company_id,
                    'class' => 'Modules\DoubleEntry\Reports\TrialNets',
                    'name' => [
                        'ar-SA' => trans('double-entry::general.trial_nets', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::general.trial_nets', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::general.trial_nets', [], 'ko-KR'),
                    ],
                    'description' => [
                        'ar-SA' => trans('double-entry::demo.reports.description.trial_nets', [], 'ar-SA'),
                        'en-GB' => trans('double-entry::demo.reports.description.trial_nets', [], 'en-GB'),
                        'ko-KR' => trans('double-entry::demo.reports.description.trial_nets', [], 'ko-KR'),
                    ],
                ],
                [
                    'settings' => ['basis' => 'accrual'],
                ],
            ],
        ];

        foreach ($rows as $row) {
            $row[1]['created_from'] = 'double-entry::seed';

            Report::firstOrCreate($row[0], $row[1]);
        }
    }
}
