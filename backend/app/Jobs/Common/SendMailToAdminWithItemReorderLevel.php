<?php

namespace App\Jobs\Common;

use App\Exports\Common\ItemRedorderLevelExport;
use App\Mail\SendEmailToNotfyUserItemReorderLevel;
use App\Models\Common\Item;
use Excel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Mail;
use function PHPUnit\Framework\isEmpty;

class SendMailToAdminWithItemReorderLevel implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $users;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($users)
    {
        $this->users=$users;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->users as $user){
            $company_id=$user->companies()->first()->id;
            $items_ids=Item::withoutGlobalScope('App\Scopes\Company')->where('company_id',$company_id)->pluck('id');
            if (count($items_ids)==0){
                continue;
            }else{
                $name_of_file='item-export-'.strtotime(Carbon::now());
                $path='item/export/re-order-level/'.$name_of_file.'.xlsx';
                $sales_report = Excel::store(new ItemRedorderLevelExport($company_id,$items_ids), $path, 'public');
                Mail::to($user->email)->send(new SendEmailToNotfyUserItemReorderLevel($path,$company_id));

            }

        }

    }
}
