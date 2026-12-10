<?php

namespace Modules\Inventory\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ItemExpiredNotificationReminded extends Notification
{
    //    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(public $item)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', 'https://laravel.com')
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'description'       => 'inventory::notifications.item_expiration.description',
            'item_name'         => $this->item?->inventory_item?->item?->name,
            'batch_number'         => $this->item?->inventory_item?->batch?->number,
            'expire_date'         => Carbon::parse($this->item?->inventory_item?->expire_date)->format('d-m-Y'),
            'route'             => route('inventory.items.show', [
                'item' => $this->item?->inventory_item?->item?->id,
                'company_id' => $this->item?->inventory_item->company_id
            ]),
        ];
    }
}
