<?php

namespace Modules\Warehouse\Jobs\Shelves;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Warehouse\Models\WarehouseShelve;

class UpdateShelve extends Job implements ShouldUpdate
{
    public function handle(): WarehouseShelve
    {

        $this->model->update($this->request->all());

        return $this->model;

    }

}
