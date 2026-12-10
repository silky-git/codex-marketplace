<?php

namespace Modules\Inventory\Jobs\Bundles;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\BundleItem;


class CreateBundleItems extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): BundleItem
    {
        $this->model = BundleItem::create($this->request->all());

        return $this->model;
    }
}
