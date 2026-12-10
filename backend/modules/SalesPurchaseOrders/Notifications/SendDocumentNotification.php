<?php

namespace Modules\SalesPurchaseOrders\Notifications;

use App\Abstracts\Notification;
use App\Models\Document\Document as Model;

class SendDocumentNotification extends Notification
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
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $this->initArrayMessage();
        $message = '';
        if($this->document->type === 'sales-order'){
            $message = 'general.sales_order_notify_message';
        }elseif($this->document->type === 'purchase-order'){
            $message = 'general.purchase_order_notify_message';
        }

        return [
            'description'       => $message,
            'item_name'         =>  $this->document->document_number,
            'route'             =>  route('sales-purchase-orders.sales-orders.show', ['sales_order' => $this->document->id , 'company_id' => $this->document->company_id]),
        ];
    }
}
