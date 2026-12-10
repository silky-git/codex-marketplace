<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Item as InventoryItem;

class UpdateInventoryItem extends Job implements ShouldUpdate
{
    public function handle(): InventoryItem
    {
        $this->model->update($this->request->all());
        $this->dispatch(new UpdateInventoryItemExpiredNotification($this->model,[
            'company_id' =>$this->model->company_id,
            'inventory_item_id' => $this->model->id,
            'expire_date' => $this->request->get('expire_date')
        ]));
        return $this->model;
    }
}
