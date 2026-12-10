<?php

namespace App\Console\Commands;

use App\Exports\Common\ItemRedorderLevelExport;
use App\Jobs\Common\SendMailToAdminWithItemReorderLevel;
use App\Models\Auth\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SendEmailToNotfiyItemMinimumLevel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:email:to:notify:item:minimum';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'send email to notify item minimum';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //get user where role admin and manger
        $users=User::withoutGlobalScope('App\Scopes\Company')->get();

        dispatch(new SendMailToAdminWithItemReorderLevel($users));
    }
}
