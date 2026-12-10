<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\FulfillmentPackUnitItem;

class CreateFulfillmentPackUnitItem extends Job implements ShouldCreate
{

    public function __construct(
        public int $document_fulfillment_id,
        public int $document_fulfillment_item_id,
        public int $fulfillment_pack_unit_id,
        public int $quantity
    ) {
        $this->document_fulfillment_id = $document_fulfillment_id;
        $this->document_fulfillment_item_id = $document_fulfillment_item_id;
        $this->fulfillment_pack_unit_id = $fulfillment_pack_unit_id;
        $this->quantity = $quantity;
    }

    public function handle(): FulfillmentPackUnitItem
    {
        $pack_unit_item =  FulfillmentPackUnitItem::create([
            'document_fulfillment_id' => $this->document_fulfillment_id,
            'document_fulfillment_item_id' => $this->document_fulfillment_item_id,
            'fulfillment_pack_unit_id' => $this->fulfillment_pack_unit_id,
            'quantity' => $this->quantity,
        ]);

        return $pack_unit_item;
    }
}
