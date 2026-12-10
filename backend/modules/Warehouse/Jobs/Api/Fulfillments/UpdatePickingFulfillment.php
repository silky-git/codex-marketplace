<?php

namespace Modules\Warehouse\Jobs\Api\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentTimeline;
use Modules\Warehouse\Jobs\Fulfillments\UpdateFulfillmentStatus;

class UpdatePickingFulfillment extends Job implements ShouldCreate
{
    public function __construct(public $request, public $fulfillment_id)
    {
        $this->fulfillment_id = $fulfillment_id;
        $this->request = $request;
    }

    public function handle(): array
    {
        $result = [
            'success' => false,
            'redirect' => "",
            'message' => "",
            'data' => null
        ];

        DB::beginTransaction();
        try {

            DocumentFulfillmentItem::where('id', $this->request->id)
                ->update([
                    'status' => $this->computeItemStatus(),
                    'picked_quantity' => $this->request->picked_quantity,
                    'issue_note' => (isset($this->request->issue_note) && !is_null($this->request->issue_note) && !empty($this->request->issue_note)) ? $this->request->issue_note : null,
                ]);

            if ($this->isFulfillmentReadyToPack()) {
                // Create Timeline
                $this->dispatch(new CreateFulfillmentTimeline(
                    (int) $this->fulfillment_id,
                    FulfillmentTimelines::END_PICKING->value
                ));

                // Update Fulfillment Status
                $this->dispatch(new UpdateFulfillmentStatus(
                    (int) $this->fulfillment_id,
                    DocumentFulfillmentsStatus::READY_PACKING->value
                ));
            }

            DB::commit();

            $result['success'] = true;
            $result['redirect'] = "";
            $result['message'] = "Success";
        } catch (\Throwable $th) {
            DB::rollback();

            $result['success'] = false;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['error'] = json_encode($th);
        }

        return $result;
    }

    private function computeItemStatus(): string
    {
        if (isset($this->request->issue_note) && !is_null($this->request->issue_note) && !empty($this->request->issue_note)) {
            return FulfillmentItemStatus::ISSUE->value;
        } else if ($this->request->picked_quantity == $this->request->quantity) {
            return FulfillmentItemStatus::PICKED->value;
        } else if ($this->request->picked_quantity < $this->request->quantity && $this->request->picked_quantity > 0) {
            return FulfillmentItemStatus::PARTIALLY_PICKED->value;
        } else {
            return FulfillmentItemStatus::UNPICKED->value;
        }
    }

    private function isFulfillmentReadyToPack(): bool
    {
        $items = DocumentFulfillmentItem::where('document_fulfillment_id', $this->fulfillment_id)->get();

        $total_items_quantity = $items->sum('quantity');

        $total_picked_quantity = $items->sum('picked_quantity');

        return ($total_items_quantity == $total_picked_quantity) ? true : false;
    }
}
