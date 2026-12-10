<?php

namespace Modules\SalesPurchaseOrders\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Common\Report;
use Illuminate\Database\Seeder;
use Modules\SalesPurchaseOrders\Reports\PurchaseOrderSummary;
use Modules\SalesPurchaseOrders\Reports\SalesOrderSummary;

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
                'class' => SalesOrderSummary::class,
                'name' => [
                    'ar-SA' => trans_choice('sales-purchase-orders::general.sales_orders', 2, [], 'ar-SA'),
                    'en-GB' => trans_choice('sales-purchase-orders::general.sales_orders', 2, [], 'en-GB'),
                    'ko-KR' => trans_choice('sales-purchase-orders::general.sales_orders', 2, [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('sales-purchase-orders::sales_orders.summary_report_description', [], 'ar-SA'),
                    'en-GB' => trans('sales-purchase-orders::sales_orders.summary_report_description', [], 'en-GB'),
                    'ko-KR' => trans('sales-purchase-orders::sales_orders.summary_report_description', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'customer', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => PurchaseOrderSummary::class,
                'name' => [
                    'ar-SA' => trans_choice('sales-purchase-orders::general.purchase_orders', 2, [], 'ar-SA'),
                    'en-GB' => trans_choice('sales-purchase-orders::general.purchase_orders', 2, [], 'en-GB'),
                    'ko-KR' => trans_choice('sales-purchase-orders::general.purchase_orders', 2, [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('sales-purchase-orders::purchase_orders.summary_report_description', [], 'ar-SA'),
                    'en-GB' => trans('sales-purchase-orders::purchase_orders.summary_report_description', [], 'en-GB'),
                    'ko-KR' => trans('sales-purchase-orders::purchase_orders.summary_report_description', [], 'ko-KR'),
                ],
                'settings' => ['group' => 'vendor', 'period' => 'monthly', 'basis' => 'accrual', 'chart' => 'line'],
            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\SalesPurchaseOrders\Reports\v2\VendorSummary',
                'name' => [
                    'ar-SA' => trans('sales-purchase-orders::general.vendor_report', [], 'ar-SA'),
                    'en-GB' => trans('sales-purchase-orders::general.vendor_report', [], 'en-GB'),
                    'ko-KR' => trans('sales-purchase-orders::general.vendor_report', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('sales-purchase-orders::general.vendor_report_desc', [], 'ar-SA'),
                    'en-GB' => trans('sales-purchase-orders::general.vendor_report_desc', [], 'en-GB'),
                    'ko-KR' => trans('sales-purchase-orders::general.vendor_report_desc', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
                'type'     => 1,
            ]
        ];

        foreach ($rows as $row) {
            Report::create($row);
        }
    }
}
