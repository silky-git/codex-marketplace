<?php

namespace Modules\Warehouse\Jobs\Api\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\DocumentItem;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Item;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\DocumentFulfillmentItem;

class IncreaseItemQuantity extends Job implements ShouldCreate
{
    public function handle(): array
    {
        DB::beginTransaction();

        try {
            $result = [
                'success' => false,
                'message' => "",
                'data' => null
            ];

            $fulfillment = DocumentFulfillment::where('id', $this->request->fulfillment_id)->first();

            $item_id = Item::where('barcode', $this->request->item_code)->value('item_id');

            $document_item_id = DocumentItem::where('document_id', $fulfillment->document_id)
                ->where('item_id', $item_id)->value('id');

            $fulfillment_item = DocumentFulfillmentItem::where('document_fulfillment_id', $this->request->fulfillment_id)
                ->where('document_item_id', $document_item_id)->first();

            if ($fulfillment_item->picked_quantity < $fulfillment_item->quantity) {
                $message = "Item quantity increased successfully";

                $fulfillment_item->increment('picked_quantity');

                $this->updateItemStatus($fulfillment_item);

                $code = 200;
            } else {
                $message = "Item quantity cannot be increased";

                $code = 409;
            }

            DB::commit();

            $result['success'] = true;
            $result['message'] = $message;
            $result['code'] = $code;
        } catch (\Throwable $th) {
            DB::rollBack();

            $result['success'] = false;
            $result['error'] = $th->getMessage();
        }

        return $result;
    }

    private function updateItemStatus(DocumentFulfillmentItem $fulfillment_item): void
    {
        if ($fulfillment_item->picked_quantity == $fulfillment_item->quantity) {
            $fulfillment_item->update(['status' => FulfillmentItemStatus::PICKED->value]);
        } else if ($fulfillment_item->picked_quantity < $fulfillment_item->quantity && $fulfillment_item->picked_quantity > 0) {
            $fulfillment_item->update(['status' => FulfillmentItemStatus::PARTIALLY_PICKED->value]);
        } else {
            $fulfillment_item->update(['status' => FulfillmentItemStatus::UNPICKED->value]);
        }
    }
}
