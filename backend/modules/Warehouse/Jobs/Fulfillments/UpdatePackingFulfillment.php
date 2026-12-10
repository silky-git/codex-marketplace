<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Models\FulfillmentPackUnitItem;

class UpdatePackingFulfillment extends Job implements ShouldCreate
{
    public $fulfillment;
    public $existing_packunits;

    public function __construct($request, $fulfillment)
    {
        $this->request = $request;
        $this->fulfillment = $fulfillment;
        $this->existing_packunits = $this->getExistingPackUnits();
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

            foreach ($this->request->items as $item) {
                $new_pack = [
                    'document_fulfillment_id' => $this->fulfillment->id,
                    'name' => $item['name'],
                    'uom' => $item['uom'],
                    'height' => (!is_null($item['height'])) ? (float) $item['height'] : null,
                    'width' => (!is_null($item['width'])) ? (float) $item['width'] : null,
                    'length' => (!is_null($item['length'])) ? (float) $item['length'] : null,
                    'weight' => (!is_null($item['weight'])) ? (float) $item['weight'] : null,
                    'is_fragile' => (!is_null($item['is_fragile'])) ? (bool) $item['is_fragile'] : false,
                    'is_packed' => (bool) $item['is_packed'],
                ];

                $fulfillment_pack = $this->dispatch(new CreateFulfillmentPackUnit(
                    ...$new_pack
                ));

                $total_qty = $this->computePackQuantity($item['items']);

                $this->createPackUnitItems(
                    $items = $item['items'],
                    $fulfillment_pack_unit_id = $fulfillment_pack->id
                );
            }

            if ($this->compareFulfillmentItemsQuantity()) {

                $this->dispatch(new UpdateFulfillmentStatus(
                    (int) $this->fulfillment->id,
                    DocumentFulfillmentsStatus::READY_SHIPPING->value
                ));

                $this->dispatch(new CreateFulfillmentTimeline(
                    (int) $this->fulfillment->id,
                    FulfillmentTimelines::END_PACKING->value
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

    /**
     * Check if item quantities are totally fulfilled or packed
     * @return Boolean
     */
    private function compareFulfillmentItemsQuantity(): bool
    {

        $first_pack_box = collect($this->request->items)->first();
        $first_box_item_id = collect($first_pack_box['items'])->value('id');
        $fulfillment_id = DocumentFulfillmentItem::where('id', $first_box_item_id)->value('document_fulfillment_id');


        $all_items_total_sum = DocumentFulfillmentItem::where('document_fulfillment_id', $fulfillment_id)->get()->sum('quantity');

        $total_packed_quantity = 0;

        ## Calculate total packed quantities for new pack units
        for ($index = 0; $index < count($this->request->items); $index++) {
            $items = $this->request->items[$index]['items'];

            for ($i = 0; $i < count($items); $i++) {
                $each_item = $items[$i];
                $total_packed_quantity += (int) $each_item['packed_quantity'];
            }
        }

        ## Calculate total packed quantities for existing pack units 
        if (!is_null($this->existing_packunits) && !empty($this->existing_packunits)) {
            $existing_quantity = $this->existing_packunits->sum('quantity');
            $total_packed_quantity += (int) $existing_quantity;
        }

        return ($all_items_total_sum == $total_packed_quantity) ? true : false;
    }

    /**
     * Get Existing pack units 
     * @return ?Collection
     */
    private function getExistingPackUnits(): ?Collection
    {
        $first_pack_box = collect($this->request->items)->first();
        $first_box_item_id = collect($first_pack_box['items'])->value('id');
        $fulfillment_id = DocumentFulfillmentItem::where('id', $first_box_item_id)->value('document_fulfillment_id');

        return FulfillmentPackUnitItem::where('document_fulfillment_id', $fulfillment_id)->get();
    }
}
