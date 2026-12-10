<?php

namespace Modules\Inventory\Jobs\Batches;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Traits\Barcode;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\InventoryItemBatch;

class UpdateBatch extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Barcode;


    public function __construct($batch, $request)
    {
        $this->model = $batch;
        $this->request = $request;
    }

    public function handle(): InventoryItemBatch
    {
        DB::transaction(function () {
            $this->model->update($this->request);
        });

        return $this->model;
    }
}
