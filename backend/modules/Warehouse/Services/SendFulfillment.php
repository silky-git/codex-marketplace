<?php

namespace Modules\Warehouse\Services;

use App\Models\Document\Document;
use Illuminate\Support\Facades\URL;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\FulfillmentPackUnit;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendFulfillment
{
    public $fulfillment;
    public string $deliveryUrl;
    public function __construct(DocumentFulfillment $fulfillment)
    {
        $this->fulfillment = $fulfillment;
        $this->deliveryUrl = 'https://logistics.silkysystems.com/api/integration/shipments';
    }

    public function run()
    {
        try {
            $this->sendCreateShipmentRequest($this->fulfillment);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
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

    public function sendCreateShipmentRequest(DocumentFulfillment $fulfillment)
    {
        info(json_encode($this->prepareShipmentData($fulfillment)));
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post(
            $this->deliveryUrl,
            $this->prepareShipmentData($fulfillment)
        );

        // Handle the response
        if ($response->successful()) {
            $data = $response->json();
            // Process your $data here
        } elseif ($response->failed()) {
            // Handle failure
            $error = $response->body();
            Log::error($error);
            // Process your $error here
        }
    }

    protected function prepareShipmentData(DocumentFulfillment $fulfillment): array
    {
        $fulfillment->load('document');
        $shipment = [];
        $warehouse = Warehouse::find($fulfillment->warehouse_id);
        $document = $fulfillment->document;
        $cod = $document->totals()->where('code', 'total')->first()?->amount;

        $packs = FulfillmentPackUnit::where('document_fulfillment_id', $fulfillment->id)
            ->select(
                "id",
                "height",
                "width",
                "length",
                "weight",
                "name"
            )->get()->toArray();


        $sender_data = [
            'name'      =>  $warehouse->name,
            'email'      =>  $warehouse->email ?? '',
            'phone'      =>  $warehouse->phone ?? '',
            'city_name'      =>  $warehouse->state ?? '',
            'address'      =>  $warehouse->address ?? '',
        ];
        $receiver_data = [
            'name'      =>  $document->contact->name,
            'email'      =>  $document->contact->email ?? $document->contact_email,
            'phone'      =>  $document->contact->phone ?? $document->contact_phone,
            'city_name'      =>  $document->contact->state ?? $document->contact_city,
            'address'      =>  $document->contact->address ?? $document->contact_address,
        ];

        $shipment['sender'] = $sender_data;
        $shipment['receiver'] = $receiver_data;
        $shipment['reference'] = $document->document_number ?? '';
        $shipment['invoice'] = $this->createShareLink($document);
        $shipment['pieces'] = $packs;
        $shipment['cod_amount'] = $cod;

        return $shipment;
    }
}
