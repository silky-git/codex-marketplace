<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\TransferOrder;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\DocumentFulfillmentItem;

class CreateFulfillment extends Job implements ShouldCreate
{
    public function handle(): array
    {
        $result = [
            'success' => false,
            'redirect' => "",
            'message' => "",
            'data' => null
        ];

        if ($this->request->document_type == get_class(new TransferOrder())) {
            $document = TransferOrder::where('id', $this->request->document_id)->first();
        } else {
            $document = Document::where('id', $this->request->document_id)->first();
        }
        
        $warehouse = Warehouse::where('id', $this->request->warehouse)->first();


        DB::beginTransaction();
        try {
            $fulfillment_doc = DocumentFulfillment::create([
                'company_id' => company_id(),
                'warehouse_id' => $this->request->warehouse,
                'document_id' => $this->request->document_id,
                'prepare_date' => $this->computePrepareDate(),
                'name' => $this->request->name ?? $document->document_number,
                'assigned_user_id' => $this->request->assigned_user_id,
                'created_by' => user_id(),
                'delivery_type' => $this->request->delivery_type ?? null,
                'status' => DocumentFulfillmentsStatus::PENDING->value,
                'document_type' => $this->request->document_type ?? get_class(new Document())
            ]);

            if (!is_null($this->request->assigned_user_id)) {
                $this->dispatch(new CreateFulfillmentTimeline(
                    $fulfillment_doc->id,
                    FulfillmentTimelines::ASSIGNED->value
                ));
            }

            $this->dispatch(new CreateFulfillmentTimeline(
                $fulfillment_doc->id,
                FulfillmentTimelines::CREATED->value
            ));

            foreach ($document->items as $item) {
                DocumentFulfillmentItem::create([
                    'document_fulfillment_id' => $fulfillment_doc->id,
                    'document_item_id' => $item->id,
                    'quantity' => $item->quantity,
                    'status' => FulfillmentItemStatus::UNPICKED->value,
                    'location_name' => $warehouse->name,
                ]);
            }

            DB::commit();

            $result['success'] = true;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['data'] = $fulfillment_doc;
        } catch (\Throwable $th) {
            DB::rollback();

            $result['success'] = false;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['error'] = $th;
        }

        return $result;
    }

    private function computePrepareDate(): \Carbon\Carbon
    {
        if (!is_null($this->request->prepare_date) && !empty($this->request->prepare_date)) {
            return \Carbon\Carbon::parse($this->request->prepare_date);
        }
        return now();
    }
}
