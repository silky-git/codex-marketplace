<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionReminderMailAlula extends Mailable
{
    use Queueable, SerializesModels;

    public $daysRemaining;

    public $tenants;

    public $subscription;

    public function __construct($daysRemaining, $tenants = [],$subscription)
    {
        $this->daysRemaining = $daysRemaining;
        $this->tenants = $tenants;
        $this->subscription = $subscription;
    }

    public function build()
    {
        $start_date = $this->subscription->start_date;
        $end_date = $this->subscription->end_date;
        //send email to the operator as text 
        return $this->view('operator.subscription-reminder-alula')
            ->from('no-reply@silkysys.com', 'Silky Systems Support')
            ->subject('Silky Systems + Hewar Group Subscription Reminder')
            ->with([
                'daysRemaining' => $this->daysRemaining,
                'tenants' => $this->tenants,
                "start_date" => $start_date,
                "end_date" => $end_date
            ]);
    }
}
