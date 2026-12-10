<?php

namespace App\Console\Commands;

use App\Models\Common\Company;
use App\Utilities\Date;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Events\InventoryItemExpiredNotificationReminded;
use Modules\Inventory\Models\InventoryItemExpiredNotification;
use Modules\Inventory\Notifications\ItemExpiredNotificationReminded;

class InventoryItemExpireReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:inventory-item-expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders for invoices';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // Disable model cache
        config(['laravel-model-caching.enabled' => false]);

        $today = Date::today();

        $start_date = $today->copy()->toDateString() . ' 00:00:00';
        $end_date = $today->copy()->toDateString() . ' 23:59:59';

        // Get all companies
        $companies = Company::withoutGlobalScopes()->whereHas('inventory_item_expired_notification',
            function (Builder $query) use ($start_date, $end_date) {
                $query->allCompanies();
                $query->whereBetween('expired_date', [$start_date, $end_date]);
            })
            ->cursor();

        foreach ($companies as $company) {
            $this->info('Sending Item expire Notification reminders for ' . $company->name . ' company.');

            // Set company
            $company->makeCurrent();
            $this->remind($company,$start_date, $end_date);
        }

        Company::forgetCurrent();
    }

    protected function remind($company,$start_date, $end_date)
    {

        $inventoryItems = InventoryItemExpiredNotification::with('inventory_item','inventory_item.item')
            ->whereBetween('expired_date', [$start_date, $end_date])
            ->cursor();
        foreach ($inventoryItems as $inventoryItem) {
            $this->info($inventoryItem->document_number . ' invoice reminded.');
            foreach ($company->users as $user) {
                if (!$user->can('read-notifications')) {
                    continue;
                }
                $user->notify(new ItemExpiredNotificationReminded($inventoryItem));
            }
        }
    }
}
