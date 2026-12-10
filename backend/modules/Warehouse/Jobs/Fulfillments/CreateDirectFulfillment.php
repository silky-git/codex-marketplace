<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Modules\Inventory\Models\TransferOrder;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Services\SendFulfillment;

class CreateDirectFulfillment extends Job implements ShouldCreate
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
                'assigned_user_id' => user_id(),
                'created_by' => user_id(),
                'delivery_type' => $this->request->delivery_type ?? null,
                'status' => DocumentFulfillmentsStatus::FULFILLED->value,
                'document_type' => $this->request->document_type ?? get_class(new Document())
            ]);

            $fulfillment_items = [];

            foreach ($document->items as $item) {
                $fulfillment_item = DocumentFulfillmentItem::create([
                    'document_fulfillment_id' => $fulfillment_doc->id,
                    'document_item_id' => $item->id,
                    'quantity' => $item->quantity,
                    'picked_quantity' => $item->quantity,
                    'status' => FulfillmentItemStatus::PICKED->value,
                    'location_name' => $warehouse->name,
                    'document_item_type' => get_class($item),
                ]);

                $fulfillment_items[] = $fulfillment_item;
            }

            // Create Packunits
            foreach ($this->request->items as $key => $item) {
                $new_pack = [
                    'document_fulfillment_id' => $fulfillment_doc->id,
                    'name' => $item['name'] . $fulfillment_doc->id . '00' . $key + 1,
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

                $updated_pack_items = $this->updatePackItemsId($pack_items = $item['items'], $all_fulfillment_items = $fulfillment_items);

                $this->createPackUnitItems(
                    $items = $updated_pack_items,
                    $fulfillment_id = $fulfillment_doc->id,
                    $fulfillment_pack_unit_id = $fulfillment_pack->id
                );
            }

            DB::commit();
            if ($this->request->delivery_type == 'delivery') {
                // $shipmentService = app(SendFulfillment::class);
                // $shipmentService = $shipmentService($fulfillment_doc);
                $shipmentService = new SendFulfillment($fulfillment_doc);
                $shipmentService->run();
            }

            if ($fulfillment_doc->document_type == get_class(new TransferOrder())) {
                $transferOrder = TransferOrder::find($fulfillment_doc->document_id);
                if ($transferOrder) {
                    $transferOrder->status = "fulfilled";
                    $transferOrder->save();
                }
            }

            $result['success'] = true;
            $result['redirect'] = route('sales-purchase-orders.sales-orders.show', ['company_id' => company_id(), 'sales_order' => $document->id]);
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
     * Updates pack units item id with the correct fulfillment item is
     * @param Array $pack_items
     * @param Array $all_fulfillment_items
     * @return array
     */
    private function updatePackItemsId(array $pack_items, array $all_fulfillment_items): array
    {
        $all_fulfillment_items_collection = collect($all_fulfillment_items);
        return collect($pack_items)->map(function ($item) use ($all_fulfillment_items_collection) {
            $ful_id =  $all_fulfillment_items_collection->where('document_item_id', $item['id'])->value('id');
            return [
                'id' => $ful_id,
                'packed_quantity' => $item['packed_quantity']
            ];
        })->toArray();
    }

    /**
     * Creates new Pack Unit Items
     * @param Array $items
     * @param Int $fulfillment_id
     * @param Int $fulfillment_pack_unit_id
     * @return void
     */
    private function createPackUnitItems(array $items, int $fulfillment_id, int $fulfillment_pack_unit_id): void
    {
        for ($index = 0; $index < count($items); $index++) {
            $item = $items[$index];
            if ((int) $item['packed_quantity'] > 0) {
                $this->dispatch(new CreateFulfillmentPackUnitItem(
                    $document_fulfillment_id = $fulfillment_id,
                    $document_fulfillment_item_id = $item['id'],
                    $fulfillment_pack_unit_id = $fulfillment_pack_unit_id,
                    $quantity = $item['packed_quantity']
                ));
            }
        }
    }

    private function logFulfillment($fulfillment)
    {
        $shipment = [];
        $warehouse = Warehouse::find($fulfillment->warehouse_id);
        $document = Document::find($fulfillment->document_id);
        $sender_data = [
            'name'      =>  $warehouse->name,
            'email'      =>  $warehouse->email ?? '',
            'phone'      =>  $warehouse->phone ?? '',
            'city'      =>  $warehouse->state ?? '',
            'address'      =>  $warehouse->address ?? '',
        ];
        $receiver_data = [
            'name'      =>  $document->contact->name,
            'email'      =>  $document->contact->email ?? '',
            'phone'      =>  $document->contact->phone ?? '',
            'city'      =>  $document->contact->state ?? '',
            'address'      =>  $document->contact->address ?? '',
        ];

        $shipment['sender'] = $sender_data;
        $shipment['receiver'] = $receiver_data;
        $shipment['reference'] = $document->document_number ?? '';
        $shipment['invoice_url'] = $this->createShareLink($document);

        Info($shipment);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  Document  $invoice
     *
     */
    public function createShareLink(Document $invoice)
    {
        $page = config('type.document.' . $invoice->type . '.route.prefix');
        $alias = config('type.document.' . $invoice->type . '.alias');

        $route = '';

        if (!empty($alias)) {
            $route .= $alias . '.';
        }

        $preview_route = $route . 'preview.' . $page . '.show';
        $signed_route = $route . 'signed.' . $page . '.show';

        try {
            $previewUrl = route($preview_route, $invoice->id);
        } catch (\Exception $e) {
            $previewUrl = '';
        }

        try {
            route($signed_route, [$this->document->id, 'company_id' => company_id()]);

            $signedUrl = URL::signedRoute($signed_route, [$invoice->id]);
        } catch (\Exception $e) {
            $signedUrl = URL::signedRoute('signed.invoices.show', [$invoice->id]);
        }
        return $signedUrl;
    }
}
