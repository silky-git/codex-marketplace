<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Models\DocumentFulfillmentComment;

class UpdatePickingFulfillment extends Job implements ShouldCreate
{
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
            $document_fulfillment_id = $this->request->items[0]['document_fulfillment_id'];
            $total_items_quantity = 0;
            $total_picked_quantity = 0;

            foreach ($this->request->items as $item) {
                DocumentFulfillmentItem::where('id', $item['id'])
                    ->update([
                        'status' => $this->computeItemStatus($item),
                        'picked_quantity' => $item['picked_quantity'],
                        'issue_note' => (isset($item['issue_note']) && !is_null($item['issue_note']) && !empty($item['issue_note'])) ? $item['issue_note'] : null,
                    ]);

                $total_items_quantity += (int) $item['quantity'];
                $total_picked_quantity += (int) $item['picked_quantity'];
            }

            $comment_ids = [];
            if ($this->request->comments) {
                foreach ($this->request->comments as $comment) {

                    if (isset($comment['id']) && DocumentFulfillmentComment::where('id', $comment['id'])->exists()) {
                        array_push($comment_ids, $comment['id']);
                    } else {
                        $nc = [
                            'document_fulfillment_id' => $document_fulfillment_id,
                            'comment' => $comment['comment'],
                            'commented_by' => $comment['commented_by']
                        ];

                        $new_comment = $this->dispatch(new CreateFulfillmentComment($nc));

                        array_push($comment_ids, $new_comment->id);
                    }
                }
            }
            if (count($comment_ids) > 0) {
                DocumentFulfillmentComment::whereNotIn('id', $comment_ids)->delete();
            }

            if ($total_items_quantity == $total_picked_quantity) {
                // Create Timeline
                $this->dispatch(new CreateFulfillmentTimeline(
                    (int) $document_fulfillment_id,
                    FulfillmentTimelines::END_PICKING->value
                ));

                // TODO update fulfillment status based on other criteria
                $this->dispatch(new UpdateFulfillmentStatus(
                    (int) $document_fulfillment_id,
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

    private function computeItemStatus($item): string
    {
        if (isset($item['issue_note']) && !is_null($item['issue_note']) && !empty($item['issue_note'])) {
            return FulfillmentItemStatus::ISSUE->value;
        } else if ($item['picked_quantity'] == $item['quantity']) {
            return FulfillmentItemStatus::PICKED->value;
        } else if ($item['picked_quantity'] < $item['quantity'] && $item['picked_quantity'] > 0) {
            return FulfillmentItemStatus::PARTIALLY_PICKED->value;
        } else {
            return FulfillmentItemStatus::UNPICKED->value;
        }
    }
}
