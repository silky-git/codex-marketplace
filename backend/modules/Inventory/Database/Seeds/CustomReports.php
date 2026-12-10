<?php

namespace Modules\Inventory\Database\Seeds;

use App\Abstracts\Model;
use App\Jobs\Common\CreateCustomReport;
use App\Models\Common\Report;
use App\Traits\Jobs;
use App\Jobs\Common\CreateReport;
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
                'class' => 'Modules\Inventory\Reports\V2\InventorySummary',
                'name' => [
                    'ar-SA' => trans('inventory::general.reports.name.inventory_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.name.inventory_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.name.inventory_summary', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.reports.description.inventory_summary', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.reports.description.inventory_summary', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.reports.description.inventory_summary', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\V2\SaleSummaryReport',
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
                'type'     => 1,
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\V2\InventoryReconciliationReport',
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


            [
                'company_id' => $company_id,
                'class' => 'Modules\Inventory\Reports\V2\CategorySalesReport',
                'name' => [
                    'ar-SA' => trans('inventory::general.category_sales_report', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.category_sales_report', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.category_sales_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('inventory::general.category_sales_report', [], 'ar-SA'),
                    'en-GB' => trans('inventory::general.category_sales_report', [], 'en-GB'),
                    'ko-KR' => trans('inventory::general.category_sales_report', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ],

        ];

        foreach ($rows as $row) {
            $row['created_from'] = 'inventory::seed';

            $this->dispatch(new CreateCustomReport($row));
        }
    }
}
