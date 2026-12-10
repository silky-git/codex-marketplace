<?php

namespace Modules\Warehouse\Jobs\Zones;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\WarehouseZone;

class CreateZone extends Job implements ShouldCreate
{
    public function handle(): WarehouseZone
    {

        return WarehouseZone::create($this->request->all());

    }
}
