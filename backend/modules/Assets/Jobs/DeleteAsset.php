<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use Modules\Assets\Models\Asset;

class DeleteAsset extends Job
{
    protected $asset;

    public function __construct($asset)
    {
        $this->asset = $asset;
    }

    public function handle(): Asset
    {
        \DB::transaction(function () {
            $this->deleteRelationships($this->asset, ['allotments']);

            $this->asset->delete();
        });

        return $this->asset;
    }
}
