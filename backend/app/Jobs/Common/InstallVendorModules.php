<?php

namespace App\Jobs\Common;

use App\Models\Common\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class InstallVendorModules implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function handle()
    {
        $company = Company::find($this->companyId);

        if (!$company) {
            Log::error("InstallVendorModules: Company not found", ['company_id' => $this->companyId]);
            return;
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

        foreach ($modules as $module) {
            try {
                $company->installModule($module);
                Log::info("Module installed", ['company_id' => $company->id, 'module' => $module]);
            } catch (\Exception $e) {
                Log::error("Module install failed", [
                    'company_id' => $company->id,
                    'module' => $module,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info("All modules installation job finished", ['company_id' => $company->id]);
    }
}
