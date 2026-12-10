<?php

namespace Modules\Warehouse\Jobs\Api\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentTimeline;
use Modules\Warehouse\Jobs\Fulfillments\UpdateFulfillmentStatus;
use Modules\Warehouse\Models\DocumentFulfillment;

class BatchUpdateStatus extends Job implements ShouldCreate
{
    public function handle(): array
    {
        DB::beginTransaction();

        try {
            $result = [
                'success' => false,
                'redirect' => "",
                'message' => "",
                'data' => null
            ];

            foreach ($this->request->fulfillment_ids as $fulfillment_id) {
                $this->dispatch(new UpdateFulfillmentStatus(
                    $fulfillment_id = (int) $fulfillment_id,
                    $type = (string) $this->request->status
                ));

                $timeline = match ($this->request->status) {
                    DocumentFulfillmentsStatus::PICKING->value => FulfillmentTimelines::START_PICKING->value,
                    DocumentFulfillmentsStatus::READY_PACKING->value => FulfillmentTimelines::END_PICKING->value,
                    DocumentFulfillmentsStatus::PACKING->value => FulfillmentTimelines::START_PACKING->value,
                    DocumentFulfillmentsStatus::READY_SHIPPING->value => FulfillmentTimelines::END_PACKING->value,
                    DocumentFulfillmentsStatus::SHIPPING->value => FulfillmentTimelines::START_SHIPPING->value,
                    DocumentFulfillmentsStatus::FULFILLED->value => FulfillmentTimelines::END_SHIPPING->value,
                    DocumentFulfillmentsStatus::CANCELED->value => FulfillmentTimelines::CLOSED->value,
                    default => ''
                };

                if (!empty($timeline)) {
                    $this->dispatch(new CreateFulfillmentTimeline(
                        $fulfillment_id = (int) $fulfillment_id,
                        $type = (string) $timeline
                    ));
                }
            }

            DB::commit();

            $result['success'] = true;
            $result['data'] = DocumentFulfillment::whereIn('id', $this->request->fulfillment_ids)->with('items')->get();
        } catch (\Throwable $th) {
            DB::rollBack();

            $result['success'] = false;
            $result['error'] = $th->getMessage();
        }

        return $result;
    }
}
