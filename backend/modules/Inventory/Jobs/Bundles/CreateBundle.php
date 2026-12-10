<?php

namespace Modules\Inventory\Jobs\Bundles;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Bundle;


class CreateBundle extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Bundle
    {
        DB::transaction(function () {
            $data = $this->request->all();
            $data['company_id'] = company_id();
            $this->model = Bundle::create($data);

            $bundle_items = $this->request->get('items_ids');
            foreach ($bundle_items as $key => $bundle_item) {
                $value_request = [
                    'bundle_id' => $this->model->id,
                    'item_id' => $bundle_item,
                ];

                $this->dispatch(new CreateBundleItems($value_request));
            }
        });

        return $this->model;
    }
}