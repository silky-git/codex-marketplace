<?php

namespace Modules\Warehouse\Jobs\Api\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Exception;
use Illuminate\Support\Collection;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentTimeline;
use Modules\Warehouse\Jobs\Fulfillments\UpdateFulfillmentStatus;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Models\FulfillmentPackUnitItem;
use Modules\Warehouse\Services\SendFulfillment;

class FinishPackingFulfillment extends Job implements ShouldCreate
{
    public $fulfillment;

    public function __construct($fulfillment)
    {
        $this->fulfillment = $fulfillment;
    }

    public function handle(): bool
    {
        if ($this->compareFulfillmentItemsQuantity()) {

            $this->dispatch(new UpdateFulfillmentStatus(
                (int) $this->fulfillment->id,
                DocumentFulfillmentsStatus::READY_SHIPPING->value
            ));

            $this->dispatch(new CreateFulfillmentTimeline(
                (int) $this->fulfillment->id,
                FulfillmentTimelines::END_PACKING->value
            ));

            $shipmentService=new SendFulfillment($this->fulfillment);
            $shipmentService->run();

            return true;
        }

        return false;
    }

    /**
     * Check if item quantities are totally fulfilled or packed
     * @return Boolean
     */
    private function compareFulfillmentItemsQuantity(): bool
    {
        $all_items_total_sum = DocumentFulfillmentItem::where('document_fulfillment_id', $this->fulfillment->id)->get()->sum('quantity');

        $total_packed_quantity = $this->getExistingPackUnits()->sum('quantity');

        return ($all_items_total_sum == $total_packed_quantity) ? true : false;
    }

    /**
     * Get Existing pack units
     * @return ?Collection
     */
    private function getExistingPackUnits(): ?Collection
    {
        return FulfillmentPackUnitItem::where('document_fulfillment_id', $this->fulfillment->id)->get();
    }
}
