<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Job\ShouldDelete;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Modules\Pos\Enums\ReservationStatusEnum;
use Modules\Pos\Models\RestaurantTable;
use Modules\Pos\Models\RestaurantTableReservation;

class CreateTableReservation extends Job implements ShouldCreate
{


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        DB::transaction(function () {
            $this->model =  RestaurantTableReservation::create([
                'table_id'       =>      $this->request['table_id'],
                'start_time'     =>      $this->request['start_time'],
                'end_time'       =>      Carbon::parse($this->request['start_time'])->addMinutes(setting('pos.reservation_duration', env('DEFAULT_RESERVATION_DURATION'))),
                'customer_name'  =>     $this->request['customer_name'],
                'customer_phone' =>     $this->request['customer_phone'],
                'estimated_waiting_time' =>     $this->request['estimated_waiting_time'],
                'status' =>     $this->request['status'] ?? ReservationStatusEnum::Waiting,
                'company_id'     =>     company_id(),
            ]);
        });

        return $this->model;
    }
}
