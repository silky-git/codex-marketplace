<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class VendorOnboardingController extends Controller
{
    public function store(\Illuminate\Http\Request $request)
    {
        try {
            $company = company();

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'cr_number'      => 'required|digits:10',
                'cr_expire_date' => 'required|date_format:Y-m-d',
                'vat_exists'     => 'required|boolean',
                'vat_number'     => 'required_if:vat_exists,true|nullable|digits:15|regex:/^3.*3$/',
                'store_name'     => 'required|string|max:255',
                'mobile_phone'   => 'required|digits:9',
                'city'           => 'required|string',
                'industrial_city'  => 'nullable|string|max:255',
                'street'         => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            setting([
                'vendor.cr_number'      => $request->cr_number,
                'vendor.cr_expire_date' => $request->cr_expire_date,
                'vendor.vat_number'     => $request->vat_exists ? $request->vat_number : 'N/A',
                'vendor.mobile'         => $request->mobile_phone,
                'vendor.city'           => $request->city,
                'vendor.street'         => $request->street,
                'company.name'          => $request->store_name,
                'vendor.industrial_city' => $request->industrial_city,
            ], $company->id)->save();

            $company->enabled = 1;
            $company->is_approved = 3;
            $company->save();

            $data = \DB::table('operator_users')
                ->where('enabled', 1)
                ->get()
                ->map(function ($u) use ($company) {
                    return [
                        'operator_id' => $u->id,
                        'company_id'       => $company->id,
                    ];
                })
                ->toArray();

            if (!empty($data)) {
                \DB::table('operator_companies')->upsert(
                    $data,
                    ['operator_id', 'company_id'], // unique keys
                );
            }


            $modules = [
                'estimates',
                'inventory',
                'marketplace',
                'offline-payments',
                'pay-tabs',
                'paypal-standard',
                'sales-purchase-orders',
                'warehouse',
            ];

            foreach ($modules as $alias) {
                Artisan::call('module:install', [
                    'alias'   => $alias,
                    'company' => $company->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Vendor upgrade requested successfully"
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
