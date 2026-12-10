<?php

namespace Modules\Warehouse\Jobs\BinLocations;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Warehouse\Models\BinLocation;

class UpdateBinLocation extends Job implements ShouldUpdate
{
    public function handle(): BinLocation
    {

        $this->model->update($this->request->all());

        return $this->model;

    }

}
