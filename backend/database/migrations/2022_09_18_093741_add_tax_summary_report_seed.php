<?php

use App\Models\Common\Report;
use App\Models\Common\Company;
use App\Models\Auth\Permission;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $companies = Company::pluck("id", "id")->toArray();
        if (!empty($companies)) {

            foreach ($companies as $company) {

                Report::updateOrCreate([
                    "company_id" => $company,
                    "class" => 'App\Reports\TaxSummaryZip'
                ], [
                    'name' => trans('reports.tax_report'),
                    'description' => trans('demo.reports.tax_report_report_by_suppliers_or_customers'),
                    'settings' => ['period' => 'quarterly', 'basis' => 'accrual'],
                ]);
            }

            Permission::updateOrCreate(
                [
                    "name" => "read-reports-tax-summary-zip"
                ],
                [
                    "display_name" => "Read Reports tax summary zip", "description" => "Read Reports tax summary zip"
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
