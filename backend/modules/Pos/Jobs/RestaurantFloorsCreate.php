<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Pos\Models\RestaurantFloor;

class RestaurantFloorsCreate extends Job implements ShouldCreate
{

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->prepareRequest();
        $this->model = RestaurantFloor::create($this->request->all());
        return $this->model;
    }

    protected function prepareRequest()
    {
        $this->request['company_id'] = company_id();
    }
}
