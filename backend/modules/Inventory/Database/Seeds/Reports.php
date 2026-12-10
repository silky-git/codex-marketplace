<?php

namespace Modules\Inventory\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Common\Report;
use App\Traits\Jobs;
use App\Jobs\Common\CreateReport;
use Illuminate\Database\Seeder;

class Reports extends Seeder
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
                'class' => 'App\Reports\IncomeSummary',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.income_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.income_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.income_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.income_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.income_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.income_summary', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'item', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\ExpenseSummary',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.expense_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.expense_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.expense_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.expense_summary', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'item', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\IncomeExpenseSummary',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.income_expense', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.income_expense', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.income_expense', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.income_expense', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.income_expense', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.income_expense', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'item', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'App\Reports\ProfitLoss',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.profit_loss', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.profit_loss', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.profit_loss', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.profit_loss', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.profit_loss', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.profit_loss', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'item', 'period' => 'quarterly', 'basis' => 'accrual'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\Item',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.stock_status', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.stock_status', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.stock_status', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.stock_status', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.stock_status', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.stock_status', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],

            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\SaleItem',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.sale_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.sale_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.sale_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.sale_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.sale_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.sale_summary', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\PurchaseItem',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.purchase_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.purchase_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.purchase_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.purchase_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.purchase_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.purchase_summary', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\v2\InventoryReconciliationReport',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.inventory_reconciliation', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.inventory_reconciliation', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.inventory_reconciliation', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.inventory_reconciliation', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.inventory_reconciliation', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.inventory_reconciliation', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ],
            // [
            //     'company_id' => $company_id,
            //     'class' => 'Modules\Inventory\Reports\ItemSummary',
            //     'name' => trans('inventory::general.reports.name.item_summary'),
            //     'description' => trans('inventory::general.reports.description.item_summary'),
            //     'settings' => [],
            // ]
        ];

        foreach ($rows as $row) {
            $row['created_from'] = 'inventory::seed';

            $this->dispatch(new CreateReport($row));
        }
    }
}
