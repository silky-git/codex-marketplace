<?php

namespace Modules\Warehouse\Jobs\Zones;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Warehouse\Models\WarehouseZone;

class UpdateZone extends Job implements ShouldUpdate
{
    public function handle(): WarehouseZone
    {

        $this->model->update($this->request->all());

        return $this->model;

    }

}
