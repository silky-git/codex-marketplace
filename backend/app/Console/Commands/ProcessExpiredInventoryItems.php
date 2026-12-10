<?php

namespace App\Console\Commands;

use App\Models\Common\Company;
use App\Utilities\Date;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Services\ExpiredInventoryItemProcessorService;

class ProcessExpiredInventoryItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:process-expired-items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process expired inventory items and move them to the spoilage warehouse';

    /**
     * The expired inventory item processor service.
     *
     * @var ExpiredInventoryItemProcessorService
     */
    protected $expiredInventoryItemProcessorService;

    /**
     * Create a new command instance.
     *
     * @param ExpiredInventoryItemProcessorService $expiredInventoryItemProcessorService
     */
    public function __construct(ExpiredInventoryItemProcessorService $expiredInventoryItemProcessorService)
    {
        parent::__construct();
        $this->expiredInventoryItemProcessorService = $expiredInventoryItemProcessorService;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        // Disable model cache
        config(['laravel-model-caching.enabled' => false]);

        $today = Date::today();

        // Get all companies that have items expiring today
        $companies = Company::withoutGlobalScopes()->whereHas('inventoryItems', function (Builder $query) use ($today) {
            $query->allCompanies();
            $query->where('expire_date', $today);
        })->cursor();

        foreach ($companies as $company) {
            $this->info('Taking action on expired items for ' . $company->name . ' company.');

            // Set the current company context
            $company->makeCurrent();

            $this->processExpiredItems($today);
        }

        Company::forgetCurrent();
    }

    /**
     * Process expired items for a given company and date.
     *
     * @param Company $company
     * @param Carbon $date
     * @return void
     */
    protected function processExpiredItems($date)
    {
        $expiredItems = InventoryItem::where('expire_date', $date)->cursor();

        foreach ($expiredItems as $item) {
            $this->info('Processing expired item: ' . $item?->item?->name);
            $this->expiredInventoryItemProcessorService->handle($item);
        }
    }
}
