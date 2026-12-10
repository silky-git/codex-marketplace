<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Pos\Models\RestaurantFloor;

class RestaurantFloorsUpdate extends Job
{


    private $id;
    private $data;
    public function __construct($id,$request)
    {
        $this->id=$id;
        $this->data=$request;
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->model = RestaurantFloor::find($this->id);
        $this->model->update($this->data->all());
        return $this->model;
    }
}
