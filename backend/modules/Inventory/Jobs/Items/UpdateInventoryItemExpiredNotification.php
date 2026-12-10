<?php

namespace Modules\Inventory\Jobs\Items;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Job\ShouldUpdate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\InventoryItemExpiredNotification;
use Modules\Inventory\Models\Item;

class UpdateInventoryItemExpiredNotification extends Job implements HasOwner, HasSource, ShouldUpdate
{
    public function handle()
    {
           $ItemExpiredNotification =  InventoryItemExpiredNotification::where([
               'company_id' => $this->request->get('company_id'),
               'inventory_item_id' => $this->request->get('inventory_item_id')
           ])->first();
        $expire_date = $this->request->get('expire_date');
        $expired_notification = setting('inventory.notifications_expired');
        if(
            $ItemExpiredNotification
            && $this->request->has('expire_date')
            && !empty($expire_date)
            && $expired_notification > 0
        ){
            $ItemExpiredNotification->update([
            'expired_date' => Carbon::parse($expire_date)->subDays($expired_notification)
            ]);
        }

        return $this->model;
    }
}
