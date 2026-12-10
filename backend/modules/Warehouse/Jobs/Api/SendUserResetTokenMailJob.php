<?php

namespace Modules\Warehouse\Jobs\Api;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;

class SendUserResetTokenMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public $user, public $token)
    {
        $this->user = $user;
        $this->token = $token;
    }
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $user = $this->user;
        $company = company();
        $from = config("mail.from.address",env("MAIL_FROM_ADDRESS","erp@silkysys.com"));
        $name = (!empty($company->name) ? $company->name : env("MAIL_FROM_NAME"));

        Mail::send('warehouse::api.emails.send-otp', ['token' => $this->token], function ($message) use ($user, $from, $name) {
            $message->to($user->email);
            $message->from($from, $name);
            $message->subject('Password Reset Email');
        });
    }
}
