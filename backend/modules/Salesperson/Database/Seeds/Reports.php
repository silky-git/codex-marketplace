<?php

namespace Modules\Salesperson\Database\Seeds;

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
                'class' => 'Modules\Salesperson\Reports\InvoiceAmount',
                'name' => [
                    'ar-SA' => trans('salesperson::general.reports.name.invoice_amount', [], 'ar-SA'),
                    'en-GB' => trans('salesperson::general.reports.name.invoice_amount', [], 'en-GB'),
                    'ko-KR' => trans('salesperson::general.reports.name.invoice_amount', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('salesperson::general.reports.description.invoice_amount', [], 'ar-SA'),
                    'en-GB' => trans('salesperson::general.reports.description.invoice_amount', [], 'en-GB'),
                    'ko-KR' => trans('salesperson::general.reports.description.invoice_amount', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],

            ],
            [
                'company_id' => $company_id,
                'class' => 'Modules\Salesperson\Reports\InvoiceCount',
                'name' => [
                    'ar-SA' => trans('salesperson::general.reports.name.invoice_count', [], 'ar-SA'),
                    'en-GB' => trans('salesperson::general.reports.name.invoice_count', [], 'en-GB'),
                    'ko-KR' => trans('salesperson::general.reports.name.invoice_count', [], 'ko-KR'),
                ],
                'description' => [
                    'ar-SA' => trans('salesperson::general.reports.description.invoice_count', [], 'ar-SA'),
                    'en-GB' => trans('salesperson::general.reports.description.invoice_count', [], 'en-GB'),
                    'ko-KR' => trans('salesperson::general.reports.description.invoice_count', [], 'ko-KR'),
                ],
                'settings' => ['period' => 'monthly', 'chart' => 'line'],
            ],
        ];

        foreach ($rows as $row) {
            Report::create($row);
        }
    }
}
