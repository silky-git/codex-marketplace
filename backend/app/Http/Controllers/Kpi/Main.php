<?php

namespace App\Http\Controllers\Kpi;

use Carbon\Carbon;
use App\Scopes\Company;
use Illuminate\Http\Request;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Kpi\Setting\Setting;
use Modules\Inventory\Models\Warehouse;
use App\Models\Common\Company as ModelCompany;

class Main extends Controller
{
    public function __invoke(Request $request)
    {

        $company = [];

        operator()->companies()->get()->pluck('name', 'id')->each(function ($item, $key) use (&$company) {
            return  $company[] = [
                'id' => $key,
                'name' => $item,
            ];
        });

        $options = [];
        $default_options = Setting::where('operator_user_id', operator_id())->pluck('value', 'key');
        foreach ($default_options as $key => $value) {
            $new_key = str_replace('operator.', '', $key);

            if($new_key == 'tenant'){
                $tenantValue = ModelCompany::where('id', $value)->first()->company_name ?? '';
                $options[$new_key] = [
                    'id' => $value,
                    'name' => is_object($tenantValue) ? $tenantValue->value : $tenantValue
                ];
            }elseif($new_key == 'date_range' || $new_key == 'time'){
                // dd(json_decode($value));
                $options[$new_key] = json_decode($value);
            }else{
                $options[$new_key] = [
                    'id' => $value,
                    'name' => $value
                ];
            }
        }

        return json_encode([
            'status' => 'success',
            'message' => 'Kpi Main Controller',
            'data' => [
                'request' => $request->all(),
                "tenants" => $company,
                "business_categories" => [
                    ["name" => trans("general.company_categories.Accessories"), "id" => trans("general.company_categories.Accessories")],
                    ["name" => trans("general.company_categories.Cosmetics"), "id" => trans("general.company_categories.Cosmetics")],
                    ["name" => trans("general.company_categories.Handmade_Craft"), "id" => trans("general.company_categories.Handmade_Craft")],
                    ["name" => trans("general.company_categories.Photography"), "id" => trans("general.company_categories.Photography")],
                    ["name" => trans("general.company_categories.Non_Profit"), "id" => trans("general.company_categories.Non_Profit")],
                    ["name" => trans("general.company_categories.Gold_Jewelery"), "id" => trans("general.company_categories.Gold_Jewelery")],
                    ["name" => trans("general.company_categories.Abaya_Clothing"), "id" => trans("general.company_categories.Abaya_Clothing")],
                    ["name" => trans("general.company_categories.Chocolate"), "id" => trans("general.company_categories.Chocolate")],
                    ["name" => trans("general.company_categories.Gift_Shop"), "id" => trans("general.company_categories.Gift_Shop")],
                    ["name" => trans("general.company_categories.Perfume"), "id" => trans("general.company_categories.Perfume")],
                    ["name" => trans("general.company_categories.Clothing"), "id" => trans("general.company_categories.Clothing")],
                    ["name" => trans("general.company_categories.Fashion"), "id" => trans("general.company_categories.Fashion")],
                    ["name" => trans("general.company_categories.Supermarket"), "id" => trans("general.company_categories.Supermarket")],
                    ["name" => trans("general.company_categories.Farmers_Honey"), "id" => trans("general.company_categories.Farmers_Honey")],
                    ["name" => trans("general.company_categories.Fruit_Market"), "id" => trans("general.company_categories.Fruit_Market")],
                    ["name" => trans("general.company_categories.Soap"), "id" => trans("general.company_categories.Soap")],
                    ["name" => trans("general.company_categories.Calighraphy"), "id" => trans("general.company_categories.Calighraphy")],
                    ["name" => trans("general.company_categories.Tea_Shop"), "id" => trans("general.company_categories.Tea_Shop")],
                    ["name" => trans("general.company_categories.Jewelery"), "id" => trans("general.company_categories.Jewelery")],
                    ["name" => trans("general.company_categories.Dates_and_honey"), "id" => trans("general.company_categories.Dates_and_honey")],
                    ["name" => trans("general.company_categories.Kids_Clothing"), "id" => trans("general.company_categories.Kids_Clothing")],
                    ["name" => trans("general.company_categories.Shoes_Clothing"), "id" => trans("general.company_categories.Shoes_Clothing")],
                    ["name" => trans("general.company_categories.Resturant"), "id" => trans("general.company_categories.Resturant")],
                    ["name" => trans("general.company_categories.coffee"), "id" => trans("general.company_categories.coffee")],
                    ["name" => trans("general.company_categories.Other"), "id" => trans("general.company_categories.Other")],
                ],
                "business_topCategories" => [
                    ["name" => "F&B", "id" => "F&B"],
                    ["name" => "Retail", "id" => "Retail"],
                ],
                "default_options" => $options,
                "is_admin" => operator()->is_admin ? 1 : 0,
                "pending_days_subscription" => $this->getSubscriptionDate(),
            ],
            "locations" => Warehouse::withoutGlobalScopes([Company::class, "users"])->select('id', 'name')->enabled()->whereIn("company_id", array_column($company, "id"))->get(),
        ]);
    }


    public function getSubscriptionDate() {
        // Check if operator, companies, and subscription exist
        $company = operator()->companies()->first();
        
        $pending_days_subscription = 0;

        // Ensure that the company and subscription exist before accessing start_date and end_date
        if ($company && $company->subscription) {
            $today = Carbon::now();
            $pending_days_subscription = $today->diffInDays($company->subscription->end_date, false); // 'false' to get negative values if the date has passed
        }

        return $pending_days_subscription;
    
        
    }
    
}
