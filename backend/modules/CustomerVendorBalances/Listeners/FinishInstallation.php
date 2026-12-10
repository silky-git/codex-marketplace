<?php

namespace Modules\CustomerVendorBalances\Listeners;

use App\Events\Module\Installed as Event;
use App\Models\Common\Report;
use App\Traits\Permissions;
use Modules\CustomerVendorBalances\Reports\CustomerBalances;
use Modules\CustomerVendorBalances\Reports\VendorBalances;

class FinishInstallation
{
    use Permissions;

    public $alias = 'customer-vendor-balances';

    /**
     * Handle the event.
     *
     * @param Event $event
     *
     * @return void
     */
    public function handle(Event $event)
    {
        if ($event->alias != $this->alias) {
            return;
        }

        $this->updatePermissions();
    }

    protected function updatePermissions()
    {
        //read-customer-vendor-balances-reports-customer-balances
        // c=create, r=read, u=update, d=delete

    }

    protected function seedReports()
    {
        Report::firstOrCreate([
            'company_id' => company_id(),
            'class' => CustomerBalances::class,
        ], [
            'name' => trans('customer-vendor-balances::general.customer-balances'),
            'description' => trans('customer-vendor-balances::general.customer-balances-desc'),
            'settings' => [
                'include_upcoming' => 'yes',
                'as_of' => date('Y-m-d')
            ],
            'created_from' => 'module::seed'
        ]);

        Report::firstOrCreate([
            'company_id' => company_id(),
            'class' => VendorBalances::class,
        ], [
            'name' => trans('customer-vendor-balances::general.vendor-balances'),
            'description' => trans('customer-vendor-balances::general.vendor-balances-desc'),
            'settings' => [
                'include_upcoming' => 'yes',
                'as_of' => date('Y-m-d')
            ],
            'created_from' => 'module::seed'
        ]);
    }
}
