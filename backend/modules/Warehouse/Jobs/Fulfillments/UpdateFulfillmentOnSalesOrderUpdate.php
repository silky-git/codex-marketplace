<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\DocumentFulfillmentItem;

class UpdateFulfillmentOnSalesOrderUpdate extends Job implements ShouldCreate
{

    public function __construct(public Document $salesOrder)
    {
    }

    public function handle(): bool
    {

        DB::beginTransaction();

        try {

            $oldFulfillment = $this->salesOrder->fulfillment;

            $this->createFulfillment($oldFulfillment);

            $oldFulfillment->forceDelete();

            DB::commit();

            return true;
        } catch (\Throwable $th) {

            DB::rollback();

            return false;
        }
    }

    private function createFulfillment(DocumentFulfillment $oldFulfillment)
    {
        $newFulfillmentData = [
            'company_id' => company_id(),
            'warehouse_id' => $oldFulfillment->warehouse_id,
            'document_id' => $this->salesOrder->id,
            'prepare_date' => $oldFulfillment->prepare_date,
            'name' => $oldFulfillment->name ?? $this->salesOrder->document_number,
            'assigned_user_id' => $oldFulfillment->assigned_user_id ?? NULL,
            'created_by' => user_id(),
            'status' => DocumentFulfillmentsStatus::PENDING->value,
        ];

        $fulfillment_doc = DocumentFulfillment::create($newFulfillmentData);

        if (!is_null($oldFulfillment->assigned_user_id)) {
            $this->dispatch(new CreateFulfillmentTimeline(
                $fulfillment_doc->id,
                FulfillmentTimelines::ASSIGNED->value
            ));
        }

        $this->dispatch(new CreateFulfillmentTimeline(
            $fulfillment_doc->id,
            FulfillmentTimelines::CREATED->value
        ));

        $newItems = Document::where('id', $this->salesOrder->id)->first()->items;

        foreach ($newItems as $item) {
            DocumentFulfillmentItem::create([
                'document_fulfillment_id' => $fulfillment_doc->id,
                'document_item_id' => $item->id,
                'quantity' => $item->quantity,
                'status' => FulfillmentItemStatus::UNPICKED->value,
                'location_name' => $oldFulfillment->warehouse->name,
            ]);
        }
    }
}
