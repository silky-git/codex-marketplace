<?php

namespace Modules\Warehouse\Jobs\BinLocations;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\BinLocation;

class CreateBinLocation extends Job implements ShouldCreate
{
    public function handle(): BinLocation
    {

        return BinLocation::create($this->request->all());

    }
}
