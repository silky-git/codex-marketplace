<?php

namespace Modules\Warehouse\Jobs\Api\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentPackUnit;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentPackUnitItem;

class SubmitPackingFulfillment extends Job implements ShouldCreate
{
    public $fulfillment;
    public $existing_packunits;

    public function __construct($request, $fulfillment)
    {
        $this->request = $request;
        $this->fulfillment = $fulfillment;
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

            $new_pack = [
                'document_fulfillment_id' => $this->fulfillment->id,
                'name' => $this->request->name,
                'uom' => $this->request->uom,
                'height' => (!is_null($this->request->height)) ? (float) $this->request->height : null,
                'width' => (!is_null($this->request->width)) ? (float) $this->request->width : null,
                'length' => (!is_null($this->request->length)) ? (float) $this->request->length : null,
                'weight' => (!is_null($this->request->weight)) ? (float) $this->request->weight : null,
                'is_fragile' => (!is_null($this->request->is_fragile)) ? (bool) $this->request->is_fragile : false,
                'is_packed' => (bool) $this->request->is_packed,
            ];

            $fulfillment_pack = $this->dispatch(new CreateFulfillmentPackUnit(
                ...$new_pack
            ));

            $total_qty = $this->computePackQuantity($this->request->items);

            $this->createPackUnitItems(
                $items = $this->request->items,
                $fulfillment_pack_unit_id = $fulfillment_pack->id
            );

            $this->dispatch(new FinishPackingFulfillment($this->fulfillment));

            DB::commit();

            $result['success'] = true;
            $result['redirect'] = "";
            $result['message'] = "Success";
        } catch (\Throwable $th) {
            DB::rollback();

            $result['success'] = false;
            $result['redirect'] = "";
            $result['message'] = "";
            $result['error'] = $th->getMessage();
        }

        return $result;
    }

    /**
     * Get Total packed quantity for each pack unit
     * @param array $items
     * @return int total 
     */
    private function computePackQuantity(array $items): int
    {
        (int) $total = 0;
        for ($index = 0; $index < count($items); $index++) {
            $total += (int)$items[$index]['packed_quantity'];
        }
        return $total;
    }

    /**
     * Creates new Pack Unit Items
     * @param Array $items
     * @param Int $fulfillment_pack_unit_id
     * @return void
     */
    private function createPackUnitItems(array $items, int $fulfillment_pack_unit_id): void
    {
        for ($index = 0; $index < count($items); $index++) {
            $item = $items[$index];
            if ((int) $item['packed_quantity'] > 0) {
                $this->dispatch(new CreateFulfillmentPackUnitItem(
                    $document_fulfillment_id = $this->fulfillment->id,
                    $document_fulfillment_item_id = $item['id'],
                    $fulfillment_pack_unit_id = $fulfillment_pack_unit_id,
                    $quantity = $item['packed_quantity']
                ));
            }
        }
    }
}
