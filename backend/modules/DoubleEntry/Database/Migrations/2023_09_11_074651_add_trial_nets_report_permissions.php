<?php

use App\Models\Common\Company;
use App\Models\Common\Report;
use App\Models\Module\Module;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Traits\Permissions as Helper;

class AddTrialNetsReportPermissions extends Migration
{
    use Helper;
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        $companies = Company::all();
        foreach ($companies as $company) {

            $isDoubleEntryModuleEnable = $this->checkIfDoubleEntryModuleIsEnabled($company->id);

            if (!$isDoubleEntryModuleEnable) {
                continue;
            }

            $this->assignTrialNetsReportToCompany($company->id);
        }

        $this->attachPermissionsToAdminRoles([
            'double-entry-reports-trial-nets' => 'r',
        ]);
    }


    public function checkIfDoubleEntryModuleIsEnabled($companyId)
    {
        return (Module::where('company_id', $companyId)
            ->where('alias', 'double-entry')
            ->where('enabled', true)
            ->exists())
            ? true : false;
    }

    public function assignTrialNetsReportToCompany($companyId)
    {
        $trialNetsReport =
            [
                [
                    'company_id' => $companyId,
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
            ];
        Report::firstOrCreate($trialNetsReport[0], $trialNetsReport[1]);
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
