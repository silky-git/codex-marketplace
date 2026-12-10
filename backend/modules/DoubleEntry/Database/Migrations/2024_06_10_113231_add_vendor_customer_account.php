<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Models\Common\Company;
use App\Models\Module\Module;
use Modules\DoubleEntry\Models\Account as Coa;
use App\Scopes\Company as CompanyScope;

class AddVendorCustomerAccount extends Migration
{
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

            $this->createVendorCustomerAccount($company->id);
        }
    }


    public function checkIfDoubleEntryModuleIsEnabled($companyId)
    {
        return (Module::where('company_id', $companyId)
            ->where('alias', 'double-entry')
            ->where('enabled', true)
            ->exists())
            ? true : false;
    }

    public function createVendorCustomerAccount($companyId)
    {
        $accounts = [
            [
                'company_id' => $companyId,
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.5000', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.5000', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.5000', 1, [], "ko-KR"),
                ],
                'code' => '5000',
                'type_id' => '7',
            ],
            [
                'company_id' => $companyId,
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.5001', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.5001', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.5001', 1, [], "ko-KR"),
                ],
                'code' => '5001',
                'type_id' => '1',
            ],
        ];

        foreach ($accounts as $account) {
            $account = Coa::firstOrCreate([
                'company_id' => $account['company_id'],
                'name' => $account['name'],
                'code' => $account['code'],
                'type_id' => $account['type_id'],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $accounts = [
            '5000',
            '5001',
        ];

        Coa::withoutGlobalScopes([CompanyScope::class])->whereIn('code', $accounts)->delete();
    }
}
