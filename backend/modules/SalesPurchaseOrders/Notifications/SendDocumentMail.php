<?php

namespace Modules\SalesPurchaseOrders\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use App\Abstracts\Notification;
use App\Models\Document\Document as Model;

class SendDocumentMail extends Notification
{
    /**
     * The item model.
     *
     * @var Model
     */
    public $document;

    public function __construct(Model $document = null)
    {
        parent::__construct();
        $this->document = $document;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $company = company();
        $from    = config("mail.from.address",env("MAIL_FROM_ADDRESS","erp@silkysys.com"));
        $name    = (!empty($company->name) ? $company->name : config('mail.from.name'));
        $message = '';
        if ($this->document->type === 'sales-order') {
            $message = 'general.sales_order_notify_message';
        } elseif ($this->document->type === 'purchase-order') {
            $message = 'general.purchase_order_notify_message';
        }

        return (new MailMessage)
            ->line(trans($message, ['value' => $this->document->document_number]))
            ->from($from, $name)
            ->action(trans('auth.invitation.button'), route('sales-purchase-orders.sales-orders.show', ['sales_order' => $this->document->id, 'company_id' => $this->document->company_id]));
    }
}
