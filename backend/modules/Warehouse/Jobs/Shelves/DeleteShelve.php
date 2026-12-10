<?php

namespace Modules\Warehouse\Jobs\Shelves;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldDelete;
use Illuminate\Support\Facades\DB;

class DeleteShelve extends Job implements ShouldDelete
{
    public function handle(): bool
    {
        DB::transaction(function () {
            $this->model->delete();
        });

        return true;
    }

}
