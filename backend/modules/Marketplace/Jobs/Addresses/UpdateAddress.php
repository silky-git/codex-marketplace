<?php

namespace Modules\Marketplace\Jobs\Addresses;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Marketplace\Models\Address;

class UpdateAddress extends Job implements ShouldUpdate
{

    public function handle(): Address
    {
        $this->model->update($this->request->all());
        return $this->model;
    }

}
