<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Pos\Models\RestaurantTable;

class RestaurantTablesUpdate extends Job implements ShouldUpdate
{


    public function handle(): RestaurantTable
    {

        \DB::transaction(function () {
            $this->model->update($this->request->all());
        });

        return $this->model;
    }

}
