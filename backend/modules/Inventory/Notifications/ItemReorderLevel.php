<?php

namespace Modules\Inventory\Notifications;

use App\Abstracts\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Modules\Inventory\Models\Item as Model;

class ItemReorderLevel extends Notification
{
    /**
     * The item model.
     *
     * @var Model
     */
    public $item;

    public function __construct(Model $item = null)
    {
        parent::__construct();

        $this->item = $item;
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
    // public function toMail($notifiable)
    // {
    //     $company = company();
    //     $from = env("MAIL_FROM_ADDRESS") ?? "erp@silkysys.com";
    //     $name = (!empty($company->name) ? $company->name : config('mail.from.name'));

    //     return (new MailMessage)
    //         ->line(trans('general.stock_level', ['value' => $this->item->item->name]))
    //         ->from($from, $name)
    //         ->action(trans('auth.invitation.button'), route('inventory.items.show', $this->item->item_id));
    // }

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
            'description'       => 'general.stock_level',
            'item_name'         => $this->item?->item?->name . ' - ' . $this->item?->warehouse?->name,
            'route'             => route('inventory.items.show', $this->item->item_id),
        ];
    }
}
