<?php

namespace Modules\Marketplace\Jobs\Addresses;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldDelete;

class DeleteAddress extends Job implements ShouldDelete
{
    public function handle(): bool
    {

        $this->model->delete();

        return true;
    }
}
