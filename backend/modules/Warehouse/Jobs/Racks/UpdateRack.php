<?php

namespace Modules\Warehouse\Jobs\Racks;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Warehouse\Models\WarehouseRack;

class UpdateRack extends Job implements ShouldUpdate
{
    public function handle(): WarehouseRack
    {

        $this->model->update($this->request->all());

        return $this->model;

    }

}
