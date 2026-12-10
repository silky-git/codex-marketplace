<?php

namespace Modules\Inventory\Jobs\Batches;

use App\Abstracts\Job;
use App\Models\Common\Item;
use App\Models\Common\Company;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Traits\Barcode;
use App\Jobs\Common\CreateItem as CoreCreateItem;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Jobs\Items\CreateInventoryItem;
use Modules\Inventory\Jobs\Modifiers\CreateModifiersItem;
use Modules\Inventory\Models\InventoryItemBatch;

class CreateBatch extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Barcode;

    public function handle(): InventoryItemBatch
    {
        DB::transaction(function () {
            $this->model = InventoryItemBatch::create($this->request->all());
        });
        
        $this->setBarcode($this->model, $this->request->barcode);
        
        return $this->model;
    }
}
