<?php

namespace App\Services;

use Carbon\Carbon;
use App\Traits\Jobs;
use App\Models\Common\Item;
use App\Models\Setting\Tax;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Pos\Models\ExhibitionsIntegration;
use Modules\Inventory\Models\Item as InventoryItem;

class ExhibitionDispatchesService
{
    use Jobs;
    protected $base_url;
    protected $enabled;

    public function __construct()
    {
        $this->base_url = env('EXHIBITION_DISPATCHES_BASE_URL', 'https://test-api.zatca.gov.sa');
        $val = (string) setting('pos.exhibition.enable_exhibition_integration', 0);

        $this->enabled = in_array($val, ['true', '1'], true);
    }


    private function checkServiceStatus()
    {
        if (!$this->enabled) {
            throw new \Exception("Service is disabled, handle accordingly");
        }
    }

    private function makeHttpRequest($url, $data)
    {
        $ch = curl_init();
        // Set the cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-ZATCA-Client-Secret: ' . setting('pos.exhibition.exhibition_client_secret'),
            'X-ZATCA-Client-Id: ' . setting('pos.exhibition.exhibition_client_id'),
        ]);

        // Set SSL options
        curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURL_SSLVERSION_TLSv1_2);

        $ciphers = 'ECDHE-RSA-AES128-GCM-SHA256:ECDHE-RSA-AES256-GCM-SHA384:ECDHE-RSA-CHACHA20-POLY1305-SHA256:ECDH-RSA-AES256-GCM-SHA384:ECDH-RSA-AES128-GCM-SHA256:ECDH-RSA-AES256-SHA384';

        // Set the ciphers option
        curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, $ciphers);

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            // Handle cURL error by throwing an exception
            throw new \Exception('Curl error: ' . curl_error($ch));
        }

        // Close the cURL session
        curl_close($ch);

        // Process the response
        $responseData = json_decode($response, true); // Assuming the response is in JSON format

        // Check if the API response indicates an error
        if (!$responseData || (isset($responseData['success']) && !$responseData['success'])) {
            // Handle API error by throwing an exception
            $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'API request failed';
            throw new \Exception($errorMessage);
        }

        // Return the JSON response on success
        return $responseData;
    }



    public function makeItemPayload($item_id = null)
    {
        //if item_id is not empty and not array, make it array
        if (!empty($item_id) && !is_array($item_id)) {
            $item_ids = [$item_id];
        } else {
            $item_ids = $item_id;
        }


        $e = ExhibitionsIntegration::where('company_id', company_id())->first();
        $payload = json_decode(optional($e)->payload ?? "[]", true);
        //get itemIds from payload
        $itemIds = [];
        if (!empty($payload)) {
            $itemIds = array_column($payload, 'itemId');
        }

        $items = Item::whereIn("sku", $itemIds)->when(!empty($item_ids), function ($query) use ($item_ids) {
            $query->whereIn("id", $item_ids);
        })
            ->where("created_from", "exhibition-integration")
            ->whereHas("pos_items", function ($q) {
                $q->where("declared", 0);
            })
            ->get();

        $payload = [];
        foreach ($items as $item) {
            if (!$item) {
                continue;
            }

            $document_items = $item->pos_items()->where("declared", 0)->get();
            $credit_note_items = $item->credit_note_items()->where("declared", 0)->get();

            $total_qty = $document_items->sum('quantity') - $credit_note_items->sum('quantity');
            //ignore if total qty is 0
            if ($total_qty == 0) {
                continue;
            }

            $payload[] = [
                "serialNumber" => $item->sku,
                "soldQuantity" => (int) $total_qty,
                "quantityValue" => (int) $item->inventory()->sum('opening_stock') ?? 0,
                "invoices" => $this->getInvoicesData($document_items),
            ];
        }

        Log::error("ITEM PAYLOAD", $payload);

        // dd("ITEM PAYLOAD", $payload);

        return $payload;
    }

    private function getInvoicesData($document_items)
    {
        $invoicesData = [];

        foreach ($document_items as $value) {
            $value->declared = 1;
            $value->save();
            $credit_note_items = [];

            if ($hasCreditNoteDocuments = $value->document->creditNoteDocuments->isNotEmpty()) {
                $credit_note_items = collect($value->document->creditNoteDocuments)
                    ->flatMap(function ($creditNoteDocument) {
                        return $creditNoteDocument->items;
                    })
                    ->map(function ($item) {
                        return [
                            'quantity' => $item->quantity,
                            'sub_total' => $item->price * $item->quantity,
                            'discount' => $item->discount_rate,
                            'tax' => $item->tax,
                            'total' => $item->total + $item->tax,
                        ];
                    })->toArray();
            }
            $qty = (int) $value->quantity - collect($credit_note_items)->sum('quantity');
            if ($qty == 0) {
                continue;
            }

            $invoicesData[] = [
                "number" => $value->document->document_number,
                "quantity" => $qty,
                "priceBeforeVat" => $value->price * $value->quantity - collect($credit_note_items)->sum('sub_total'),
                "priceAfterVat" => $value->price * $value->quantity + $value->tax - collect($credit_note_items)->sum('total'),
                "date" => Carbon::parse($value->document->issued_at)->format('Y-m-d H:i'),
            ];
        }

        return $invoicesData;
    }

    public function declareExhibitionDispatchItems($item_id = null)
    {

        if(in_array(setting("pos.exhibition.declared_items"), ['true', '1'], true)){
            throw new \Exception("Items already declared");
        }

        $url = "{$this->base_url}/test/third-party/v1/zatca/exhibition/items";
        try {
            $items = $this->makeItemPayload($item_id);

            if (empty($items)) {
                throw new \Exception("No items to declare");
            }

            Log::error([
                "declaration" => [
                    "portCode" => setting('pos.exhibition.exhibition_port_code'),
                    "number" => setting('pos.exhibition.exhibition_declaration_number'),
                    "date" =>  setting('pos.exhibition.exhibition_declaration_date'),
                ],
                "items" => $items,
            ]);

            $response = $this->makeHttpRequest($url, [
                "declaration" => [
                    "portCode" => setting('pos.exhibition.exhibition_port_code'),
                    "number" => setting('pos.exhibition.exhibition_declaration_number'),
                    "date" =>  setting('pos.exhibition.exhibition_declaration_date'),
                ],
                "items" => $items,
            ]);

            
            //save settings deleclared items status to true
            setting()->set([
                'pos.exhibition.declared_items' => true,
            ]);
            setting()->save();

          return  $this->successResponse($response,$items,true);
        } catch (RequestException $e) {
            $response = $e->response->json();
            return $this->errorResponse($response);
        }
    }


    private function successResponse($response,$data = [],$is_print_download = false)
    {
        Log::error("SUCCESS RESPONSE DEBUG INGORE IT", $response);
        if (isset($response['header']['status']['code']) && $response['header']['status']['code'] == "I000000") {
            if($is_print_download){
                //push to $response as items_list 
                $response["items_list"] = $data;
            }
            return $response;
        } else {
            $message = (
                isset($response['header']['status']['code']) && isset($response['header']['status']['description'])
            )
                ? $response['header']['status']['code'] . " -- " . $response['header']['status']['description'] . " --  requestId " . $response['header']['requestID']
                : "Exhibition declaration failed: something went wrong";
            throw new \Exception($message);
        }
    }


    private function errorResponse($response)
    {
        Log::error("ERROR RESPONSE DEBUG INGORE IT", $response);
        $message = (
            isset($response['header']['status']['code']) && isset($response['header']['status']['description'])
        )
            ? $response['header']['status']['code'] . " -- " . $response['header']['status']['description'] . " --  requestId " . $response['header']['requestID']
            : "Exhibition declaration failed: something went wrong";
        return $message;
    }

    public function declareExhibitionDispatch($payload = null)
    {
        $this->checkServiceStatus();
        $datetimeString = now()->toDateString(); // Assuming you want the current date as a datetime string

        if (empty($payload)) {
            $payload = [
                "declaration" => [
                    "portCode" => setting('pos.exhibition.exhibition_port_code'),
                    "number" => setting('pos.exhibition.exhibition_declaration_number'),
                    "date" =>  setting('pos.exhibition.exhibition_declaration_date'),
                ],
                "pointOfSales" => [
                    [
                        "ID" => company_id() . auth()->id(),
                        "description" => "Point of sale description (optional)"
                    ]
                ],
            ];
        }


        $url = "{$this->base_url}/test/third-party/v1/zatca/exhibition/declaration";

        try {
            $response = $this->makeHttpRequest($url, $payload);
            $this->saveSuccessPayloadToDb($response["result"] ?? []);
            $this->saveItemPayloadFormat($response["result"] ?? []);

            return $this->successResponse($response);
        } catch (RequestException $e) {
            $response = $e->response->json();
            return $this->errorResponse($response);
        }
    }





    private function saveItemPayloadFormat($items = null)
    {

        $this->deleteItemsNewDeclaration();
        if (empty($items)) {
            return null;
        }

       $tax_id =  optional(Tax::where("rate",15)->first())->id;

        $rtn = [];
        $i = 0;
        foreach ($items as $item) {
            $request = request();
            $request->replace([
                "company_id" => company_id(),
                "created_from" => "exhibition-integration",
                'type' => 'product',
                'name' => $item['itemDescription'],
                'sale_information' => true,
                'purchase_information' => true,
                'sale_price' => $item['itemUnitPrice'],
                'purchase_price' => 0,
                'returnable' => "true",
                'track_inventory' => "true",
                'add_variants' => "false",
                'sku' => $item["itemId"],
                'barcode' => $item["itemId"],
                'unit' => "Pieces",
                'default_warehouse' => setting("inventory.default_warehouse"),
                'opening_stock' => $item['itemQuantity'],
                'tariffCode' => $item['tariffCode'],
                'tariffCodeDescriptionArabic' => $item['tariffCodeDescriptionArabic'],
                'customsDuty' => $item['customsDuty'] ?? 0,
                'items' => [
                    [
                        'default_warehouse' => true,
                        'opening_stock' => $item['itemQuantity'],
                        'reorder_level' => 0,
                        'name' => 0,
                        'sku' => $item["itemId"],
                        'barcode' => $item["itemId"],
                        'sale_price' => 0,
                        'purchase_price' => 0,
                        'warehouse_id' => setting("inventory.default_warehouse"),
                    ]
                ],
                'item_backup' => [
                    [
                        'default_warehouse' => null,
                        'opening_stock' => null,
                        'reorder_level' => null,
                        'name' => null,
                        'sku' => null,
                        'barcode' => null,
                        'sale_price' => null,
                        'purchase_price' => null,
                    ]
                ],


                'variants' => [
                    [
                        'variant_id' => null,
                    ]
                ],

                'enabled' => 1,
                'description' => $item['itemDescription'],
                'category_id' => null,
                'de_income_account_id' => null,
                'de_expense_account_id' => null,
                'unit' => "Pieces",
                "tax_ids" => [
                    $tax_id
                ]
            ]);

            //check if item exists
            $item = Item::where('company_id', company_id())->where('sku', $item["itemId"])->first();

            if (empty($item)) {
                $this->dispatch(new CreateItem($request));
            }
        }

        return $rtn;
    }

    private function saveSuccessPayloadToDb($items = null)
    {

        //if ExhibitionsIntegration exists, delete it and create new one
        $exhibition_integration = ExhibitionsIntegration::where('company_id', company_id())->first();
        if ($exhibition_integration) {
            $exhibition_integration->delete();
        }

        $exhibition_integration = ExhibitionsIntegration::create([
            'company_id' => company_id(),
            'user_id' => auth()->id(),
            'payload' => json_encode($items),
            'log_datetime' => Carbon::now(),
            'declaration_number' => setting('pos.exhibition.exhibition_declaration_number'),
        ]);


        return $exhibition_integration;
    }

    private function deleteItemsNewDeclaration()
    {
        $exhibition_integration = ExhibitionsIntegration::where('company_id', company_id())->latest()->first();

        $get_trashed_exhibition_integration = ExhibitionsIntegration::where('company_id', company_id())->latest()->onlyTrashed()->first();

        $current_id = optional($exhibition_integration)->declaration_number;

        $get_trashed_id = optional($get_trashed_exhibition_integration)->declaration_number;


        if ($current_id != $get_trashed_id) {

            $items = Item::where('company_id', company_id())->where('created_from', 'exhibition-integration')->get();

            foreach ($items as $item) {

                if ($item->pos_items()->count() == 0) {
                    InventoryItem::where('item_id', $item->id)->delete();
                    $item->delete();
                }
            }
        }
    }


    public function downloadPdf($data = [])
    {
        if (empty($data)) {
            return null;
        }

        //make pdf from html
        $pdf = \PDF::loadView('exhibition.exhibition_dispatches_pdf',compact('data'));
        //download pdf
        return $pdf->output();
    }
}
