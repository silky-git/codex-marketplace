<?php

namespace App\Listeners\Auth;

use App\Events\Auth\NewUserCreate;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Str;
use Mail;

class SendMailOnNewUserCreate
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(NewUserCreate $event)
    {
        $token = Str::random(64);
        $user = $event->user;
        \DB::table('user_verify_tokens')->insert([
            'token'                     =>    $token,
            'user_id'                   =>    $user->id,
        ]);

        try {
            $company = company();
            $from = config("mail.from.address",env("MAIL_FROM_ADDRESS","erp@silkysys.com"));
            $name = (!empty($company->name) ? $company->name : env("MAIL_FROM_NAME"));
            Mail::send('auth.email.verfiy-email', ['token' => $token], function ($message) use ($user, $from, $name) {
                $message->to($user->email);
                $message->from($from, $name);
                $message->subject('Email Verification Mail');
            });
        } catch (\Exception $e) {
        }
    }
}
