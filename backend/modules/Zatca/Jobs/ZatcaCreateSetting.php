<?php

namespace Modules\Zatca\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Zatca\Models\ZatcaSetting;
use Modules\Zatca\Objects\Setting;
use Modules\Zatca\Services\SettingService;

class ZatcaCreateSetting implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    protected $request;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $zatca_setting = ZatcaSetting::updateOrCreate(
            ['company_id' => company_id()],
            $this->request
        );
        $setting = new Setting(
            $zatca_setting->otp,
            $zatca_setting->emailAddress,
            $zatca_setting->commonName,
            $zatca_setting->organizationalUnitName,
            $zatca_setting->organizationName,
            $zatca_setting->taxNumber,
            $zatca_setting->registeredAddress,
            $zatca_setting->businessCategory,
            null,
            $zatca_setting->business_type ?? "1100",
            'SA'
        );

        $zatca_keys_service = new SettingService($setting);
        $keys = $zatca_keys_service->generate();
        dispatch(new ZatcaCreateSettingKeys($keys));
    }
}
