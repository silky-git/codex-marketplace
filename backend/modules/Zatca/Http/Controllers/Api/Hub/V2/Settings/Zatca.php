<?php

namespace Modules\Zatca\Http\Controllers\Api\Hub\V2\Settings;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Zatca\Models\ZatcaSetting;
use Modules\Zatca\Enums\BusinessType;

class Zatca extends Controller
{

    public function show(): JsonResponse
    {
        $setting = ZatcaSetting::where('company_id', company_id())->first();


        $businessTypes = [];
        foreach (BusinessType::getBusinessType() as $id => $name) {
            $businessTypes[] = [
                'id'   => $id,
                'name' => $name
            ];
        }

        return $this->successResponses([
            'settings' => [
                'enabled'                => (int) setting('zatca.enabled', 0),
                'environment'            => setting('zatca.environment', 'sandbox'),

                'organizationName'       => $setting->organizationName ?? '',
                'commonName'             => $setting->commonName ?? '',
                'organizationalUnitName' => $setting->organizationalUnitName ?? '',
                'emailAddress'           => $setting->emailAddress ?? '',
                'taxNumber'              => $setting->taxNumber ?? '',
                'otp'                    => $setting->otp ?? '',
                'business_type'          => $setting->business_type ?? '',
                'businessCategory'       => $setting->businessCategory ?? '',

                'registeredAddress'      => $setting->registeredAddress ?? '',
                'street_name'            => $setting->street_name ?? '',
                'building_number'        => $setting->building_number ?? '',
                'postal_number'          => $setting->postal_number ?? '',
                'city'                   => $setting->city ?? '',
                'city_sub_division'      => $setting->city_sub_division ?? '',
                'plot_identification'    => $setting->plot_identification ?? '',

            ],
            'options' => [
                'business_types' => $businessTypes
            ]
        ], 'ZATCA settings retrieved successfully.');
    }


    public function update(Request $request): JsonResponse
{
    if ($request->has('enabled')) {
        setting(['zatca.enabled' => $request->enabled]);
    }
    if ($request->has('environment')) {
        setting(['zatca.environment' => $request->environment]);
    }
    setting()->save();

    $zatcaData = $request->only([
        'organizationName',
        'commonName',
        'organizationalUnitName',
        'emailAddress',
        'taxNumber',
        'otp',
        'business_type',
        'businessCategory',
        'registeredAddress',
        'street_name',
        'building_number',
        'postal_number',
        'city',
        'city_sub_division',
        'plot_identification'
    ]);

    $setting = \Modules\Zatca\Models\ZatcaSetting::updateOrCreate(
        ['company_id' => company_id()],
        $zatcaData
    );

    $crNumber = setting("company.cr_number");

    if (!empty($crNumber) && $request->filled('otp')) {
        dispatch(new \Modules\Zatca\Jobs\ZatcaCreateSetting($zatcaData));
        $msg = trans('messages.success.updated', ['type' => 'ZATCA Settings & Onboarding Started']);
    } else {
        $msg = trans('messages.success.updated', ['type' => 'ZATCA Settings (Data Saved)']);
    }

    return $this->successResponses(
        $setting,
        $msg
    );
}
}
