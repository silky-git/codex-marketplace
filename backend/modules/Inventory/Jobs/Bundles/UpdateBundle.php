<?php

namespace Modules\Inventory\Jobs\Bundles;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Job\ShouldUpdate;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\BundleItem;


class UpdateBundle extends Job implements ShouldUpdate
{
    public function handle(): Bundle
    {
        DB::transaction(function () {
            $this->model->update($this->request->all());

            // Delete current items
            BundleItem::where('bundle_id',$this->model->id)->delete();
           

            $bundle_items = $this->request->get('items_ids');

            foreach ($bundle_items as $bundle_item) {
                $value_request = [
                    'bundle_id'       => $this->model->id,
                    'item_id'              => $bundle_item,
                ];

                $this->dispatch(new CreateBundleItems($value_request));
            }
        });

        return $this->model;
    }
}
