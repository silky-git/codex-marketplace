<?php

namespace App\Http\Controllers\Settings;

use App\Abstracts\Http\SettingController;

class Company extends SettingController
{
    public function edit()
    {
        $company_categories = trans("general.company_categories");
        $main_company_category = trans("general.main_company_category");
        return view('settings.company.edit',compact('company_categories',"main_company_category"));
    }
}
