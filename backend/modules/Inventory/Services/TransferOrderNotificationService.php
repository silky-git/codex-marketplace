<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Models\TransferOrder;

class TransferOrderNotificationService
{
/**
     * Send notifications to users.
     *
     * @param  \Modules\Inventory\Models\TransferOrder $transferOrder
     * @param  string $notificationClass
     * @return void
     */
    public function sendNotifications(TransferOrder $transferOrder, string $notificationClass)
    {
        // Eager load related data
        $transferOrder->load([
            'source_warehouse.users',
            'destination_warehouse.users',
            'source_warehouse.parentWarehouse.users',
            'destination_warehouse.parentWarehouse.users'
        ]);

        // Collect all users
        $users = collect()
            ->merge($transferOrder->source_warehouse->users ?? [])
            ->merge($transferOrder->destination_warehouse->users ?? [])
            ->merge($transferOrder->source_warehouse->parentWarehouse->users ?? [])
            ->merge($transferOrder->destination_warehouse->parentWarehouse->users ?? [])
            ->unique('id');

        // Notify users
        foreach ($users as $user) {
            if ($user->can('read-notifications')) {
                $user->notify(new $notificationClass($transferOrder));
            }
        }
    }
}
