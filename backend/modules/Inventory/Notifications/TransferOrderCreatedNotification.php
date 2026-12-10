<?php

namespace Modules\Inventory\Notifications;

use App\Abstracts\Notification;
use Modules\Inventory\Models\TransferOrder as Model;

class TransferOrderCreatedNotification extends Notification
{
    /**
     * The transferOrder model.
     *
     * @var Model
     */
    public $transferOrder;

    public function __construct(Model $transferOrder = null)
    {
        parent::__construct();

        $this->transferOrder = $transferOrder;
    }

    /**
     * Get the notification's channels.
     *
     * @param  mixed  $notifiable
     * @return array|string
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
       //
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function toArray($notifiable)
    {
        $this->initArrayMessage();
        return [
            'description'       => 'general.transfer_order_created_notification_description',
            'transfer_order_number'         => $this->transferOrder?->transfer_order_number,
            'source_warehouse'    => $this->transferOrder?->source_warehouse?->name,
            'destination_warehouse'    => $this->transferOrder?->destination_warehouse?->name,
            'route'             => route('inventory.transfer-orders.show', $this->transferOrder->id),
        ];
    }
}
