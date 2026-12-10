<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\Item;

class CreateInventoryItem extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Item
    {
        $this->model = Item::create($this->request->all());

        $cleanedData = $this->cleanRequestData($this->request->all());

        $this->model = Item::create($cleanedData);
        $this->dispatch(new CreateInventoryItemExpiredNotification([
            'company_id' =>$this->model->company_id,
            'inventory_item_id' => $this->model->id,
            'expire_date' => $this->request->get('expire_date')
        ]));

        return $this->model;
    }

    private function cleanRequestData($data)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = !empty($value) ? $value[0] : null;
            }
        }

        return $data;
    }
}
