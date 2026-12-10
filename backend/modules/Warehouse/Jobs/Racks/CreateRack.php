<?php

namespace Modules\Warehouse\Jobs\Racks;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\WarehouseRack;

class CreateRack extends Job implements ShouldCreate
{
    public function handle(): WarehouseRack
    {

        return WarehouseRack::create($this->request->all());

    }
}
