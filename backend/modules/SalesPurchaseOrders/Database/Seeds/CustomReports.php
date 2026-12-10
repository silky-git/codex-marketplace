<?php

namespace Modules\SalesPurchaseOrders\Database\Seeds;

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
            $row['created_from'] = 'inventory::seed';

            $this->dispatch(new CreateCustomReport($row));
        }
    }
}
