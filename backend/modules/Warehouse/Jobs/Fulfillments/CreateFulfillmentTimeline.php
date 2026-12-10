<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\DocumentFulfillmentTimeline;

class CreateFulfillmentTimeline extends Job implements ShouldCreate
{
    public $type;
    public $fulfillment_id;

    public function __construct(int $fulfillment_id, string $type)
    {
        $this->type = $type;
        $this->fulfillment_id = $fulfillment_id;
    }

    public function handle(): DocumentFulfillmentTimeline
    {
        $timeline =  DocumentFulfillmentTimeline::create([
            'type' => $this->type,
            'document_fulfillment_id' => $this->fulfillment_id,
        ]);
        return $timeline;
    }
}
