<?php

namespace Modules\Inventory\Observers\TransferOrder;

use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\TransferOrder;
use Modules\Inventory\Notifications\TransferOrderCreatedNotification;
use Modules\Inventory\Notifications\TransferOrderStatusUpdatedNotification;
use Modules\Inventory\Services\TransferOrderNotificationService;

class TransferOrderObserver
{
    protected $notificationService;

    public function __construct(TransferOrderNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Listen to the created event.
     *
     * @param  \Modules\Inventory\Models\TransferOrder $transferOrder
     * @return void
     */
    public function created(TransferOrder $transferOrder)
    {
        try {
            $this->notificationService->sendNotifications($transferOrder, TransferOrderCreatedNotification::class);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Listen to the updated event.
     *
     * @param  \Modules\Inventory\Models\TransferOrder $transferOrder
     * @return void
     */
    public function updated(TransferOrder $transferOrder)
    {
        try {
            if ($transferOrder->isDirty('status') && !empty($transferOrder->status)) {
                $this->notificationService->sendNotifications($transferOrder, TransferOrderStatusUpdatedNotification::class);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
