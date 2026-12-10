<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use Spatie\Activitylog\Models\Activity;

class CreateOrderTransactions extends Job
{
    use Documents;

    protected $order;

    protected $request;

    public function __construct($order, $request)
    {
        $this->order = $order;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle()
    {
        foreach ($this->request['payments'] as $payment) {
            $payment['paid_at'] = $this->order->issued_at;
            $payment['payment_method'] = $this->getPaymentMethod($payment['type']);
            $payment['account_id'] = $this->getAccountId($payment['type']);
            $payment['category_id'] = setting('pos.general.sale_category_id');
            $payment['type'] = 'income';
            $payment['reference'] = $payment['reference'] ?? '';
            $payment['number'] = $this->getNextTransactionNumber();
            if(isset($payment['mada_callback'][0])){
                $payment['mada_callback'] =json_encode($payment['mada_callback'][0]);
            }
            $this->dispatch(new CreateBankingDocumentTransaction($this->order, $payment));
           
           // add payment log to order
            $paymentMethod  = $payment['payment_method'] == "offline-payments.bank_card.pos" ? trans("pos::pos.card") : trans("pos::pos.cash");
            activity('document payment added')
            ->performedOn($this->order)
            ->causedBy(auth()->user())
            ->withProperties([
                'amount' => $payment['amount'],
                'payment_method' => $paymentMethod ,
            ])
            ->tap(function (Activity $activity) use($payment , $paymentMethod) {
                $descriptions = [
                    'en-GB' => "Payment added to order number {$this->order->document_number} , amount : {$payment['amount']} , payment method : {$paymentMethod}",
                    'ar-SA' => "تم إضافة الدفع لطلب رقم {$this->order->document_number}، المبلغ: {$payment['amount']}، طريقة الدفع: {$paymentMethod}",
                ];
                $activity->description = json_encode($descriptions);
                $activity->event = "documentPaymentAdded";
            })
            ->log("payment added");
        }

        if ($this->request['change']) {
            $this->dispatch(new CreateBankingDocumentTransaction($this->order, [
                'paid_at'        => $this->order->issued_at,
                'payment_method' => 'offline-payments.cash.1',
                'account_id'     => setting('pos.general.cash_account_id'),
                'category_id'    => setting('pos.general.sale_category_id'),
                'type'           => 'expense',
                'amount'         => $this->request['change'],
                'number'         => $this->getNextTransactionNumber(),
            ]));
        }
        
        // convert the pos order status to processed if it's fully paid
        if($this->order->type == "pos-order" && $this->order->status == "partial" && $this->order->paid >= $this->order->amount){
            $this->order->status = "processed";
            $this->order->save();
        }
    }

    public function getPaymentMethod($type='cash'){

        switch($type){
            case 'cash':
                return setting('pos.general.cash_payment_method');
            case 'credit-card':
                return setting('pos.general.card_payment_method');
            case 'payment_transfer':
                return setting('pos.general.payment_transfer_payment_method');
           default:
                return setting('pos.general.cash_payment_method');
        }
    }

    public function getAccountId($type='cash'){
        switch($type){
            case 'cash':
                return setting('pos.general.cash_account_id');
            case 'credit-card':
                return setting('pos.general.card_account_id');
            case 'payment_transfer':
                return setting('pos.general.payment_transfer_account_id');
            default:
                return setting('pos.general.cash_account_id');
        }
    }
}
