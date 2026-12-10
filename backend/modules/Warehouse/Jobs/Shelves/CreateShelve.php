<?php

namespace Modules\Warehouse\Jobs\Shelves;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\WarehouseShelve;

class CreateShelve extends Job implements ShouldCreate
{
    public function handle(): WarehouseShelve
    {

        return WarehouseShelve::create($this->request->all());

    }
}
