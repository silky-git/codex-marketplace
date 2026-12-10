<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Warehouse\Models\DocumentFulfillment;

class UpdateFulfillmentStatus extends Job implements ShouldUpdate
{
    public $type;
    public $fulfillment_id;

    public function __construct(int $fulfillment_id, string $type)
    {
        $this->type = $type;
        $this->fulfillment_id = $fulfillment_id;
    }

    public function handle()
    {
        DocumentFulfillment::where('id', $this->fulfillment_id)
            ->update([
                'status' => $this->type,
            ]);
    }
}
