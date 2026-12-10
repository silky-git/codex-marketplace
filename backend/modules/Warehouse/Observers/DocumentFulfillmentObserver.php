<?php

declare(strict_types=1);

namespace Modules\Warehouse\Observers;

use App\Traits\Relationships;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Services\SendFulfillment;
use Modules\Warehouse\Models\DocumentFulfillment;

class DocumentFulfillmentObserver
{
    use Relationships;

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(DocumentFulfillment $fulfillment): void
    {
        $this->deleteFulfillmentRelationships($fulfillment, false);
    }

    /**
     * Handle the User "forceDeleted" event.
     */
    public function forceDeleted(DocumentFulfillment $fulfillment): void
    {
        $this->deleteFulfillmentRelationships($fulfillment, true);
    }

    private function deleteFulfillmentRelationships(DocumentFulfillment $fulfillment, bool $forceDelete = false): bool
    {
        DB::beginTransaction();

        try {

            $this->deleteRelationships($fulfillment, [
                'comments',
                'timelines',
                'items',
                'pack_units'
            ], $forceDelete);

            DB::commit();

            return true;
        } catch (\Throwable $th) {

            DB::rollBack();

            return false;
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function updated(DocumentFulfillment $fulfillment): void
    {
        if($fulfillment->status == 'fulfilled' && $fulfillment->delivery_type == 'delivery') {
            $createShipmentService = new SendFulfillment($fulfillment);
            $createShipmentService->run();
        }
    }
}
