<?php

namespace Modules\Pos\Http\Controllers\Api;

use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use App\Events\Document\DocumentCancelled;
use Illuminate\Http\Request;
use App\Models\Common\Item;
use App\Models\Document\Document;
use App\Models\Document\DocumentOptions;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Pos\Services\DeliverectService;
use Modules\Pos\Jobs\CreateOrder;
use Modules\Pos\Jobs\SyncDeliverectProducts;
use Modules\Pos\Models\Deliverect;

class DeliverectController extends ApiController
{
    protected $deliverectService;

    public function __construct(DeliverectService $deliverectService)
    {
        $this->deliverectService = $deliverectService;
    }

    /**
     * Recieve orders webhook from deliverect.
     * @param int $companyID Encrypted tenant ID
     */
    public function orderWebhook($companyID)
    {
        $request = Request()->all();
        if (isset($request['status']) && $request['status'] == "1") {
            return $this->createOrder($companyID);
        }
        if (isset($request['status']) && $request['status'] == "100") {
            return  $this->cancelOrder($companyID);
        }
    }

    /**
     * Create order and invoice in pos after the order is created on deliverect.
     * @param int $companyID Encrypted tenant ID
     */
    public function createOrder($companyID)
    {
        $companyID = decrypt($companyID);
        $company = company($companyID);
        $company->makeCurrent();

        $request = Request()->all();
        // prepare pos order request and send it to CreateOrder Job
        $posRequest['company_id'] = $companyID;
        $posRequest['discount'] = isset($request['discountTotal']) ? -$request['discountTotal'] / 100 : 0;
        $posRequest['delivery_cost'] = isset($request['deliveryCost']) ? $request['deliveryCost'] / 100 : 0;
        $posRequest['service_charge'] = isset($request['serviceCharge']) ? $request['serviceCharge'] / 100 : 0;
        $posRequest['tip'] = isset($request['tip']) ? $request['tip'] / 100 : 0;
        $posRequest['discount_type'] = 'normal';
        $posRequest['due_at'] = $request['_created'];
        $posRequest['issued_at'] = $request['_created'];
        $posRequest['options'] = [
            'deliverect_order_id' => $request['_id'],
            'deliverect_channel_order_display_id' => $request['channelOrderDisplayId'],
            'deliverect_channel' => $this->deliverectService->mapDeliverectChannels($request['channel']),
            'order_type' => $this->mapDeliverectOrderTypes($request['orderType']),
            'order_note' => $request['note'],
            'preperation_status' => 'new',
        ];
        if (isset($request['table'])) {
            $posRequest['options']['table_number'] = $request['table'];
        }
        if (isset($request['deliveryAddress']) && count($request['deliveryAddress']) > 0) {
            $posRequest['options']['delivery_address'] = $this->deliverectService->formatDeliveryAddress($request['deliveryAddress']);
        }
        $posRequest['created_from'] = 'deliverect::ui';
        if ($request['orderIsAlreadyPaid'] == false) {
            $posRequest['status'] = 'draft';
        } else {
            $posRequest['payments'] = [
                [
                    'type' => $request['payment']['type'] == '0' ? "bank" : "cash",
                    'amount' => $request['payment']['amount'] / 100,
                ]
            ];
        }
        if (isset($request['customer']) && isset($request['customer']['phoneNumber'])) {
            $posRequest['contact_phone'] = $request['customer']['phoneNumber'];
        }
        if (isset($request['customer']) && isset($request['customer']['name'])) {
            $posRequest['contact_name'] = $request['customer']['name'];
        }
        $posRequest['items'] = [];
        foreach ($request['items'] as $key => $value) {
            $subItemsSum = 0;
            $posItem = Item::where('company_id', $companyID)->where('id', $value['plu'])
                ->select('id', 'name', 'sku', 'sale_price', 'category_id')->first();
            if (!$posItem) {
                return response()->json(array(
                    'order_status'      =>  120,
                    'message_code'   =>  'Unkown PLU',
                    'message' => 'the item (' . $value['name'] . ') is not exist in the pos',
                ), 404);
            }
            $salePrice =  $value['price'] / 100; // price is including taxes
            $items['item_id'] = $posItem->id;
            $items['quantity'] = $value['quantity'];
            $items['name'] = $value['name'];
            $items['price'] = $salePrice;
            $items['item_type'] = "item";
            $items['tax_ids'] = [];
            if (isset($value['subItems'])) {
                foreach ($value['subItems'] as $subItem) {
                    $subItemsSum += ($subItem['price'] / 100);
                }
            }
            $items['sub_items_price'] = $subItemsSum;
            if (isset($posItem->default_warehouse_id)) {
                $items['warehouse_id'] = $posItem->default_warehouse_id;
            }
            $items['item_modifiers_ids'] = $this->deliverectService->formatModifiersIdsForCreateOrder($value);
            $posRequest['items'][] = $items;
        }
        $response = $this->ajaxDispatch(new CreateOrder($posRequest));
        $company->forgetCurrent();
    }

    /**
     * Sync pos products to deliverect.
     * @param int $companyID Encrypted tenant ID
     */
    public function syncProductsToDeliverect($companyID)
    {
        try {

            // decrypt the ecrypted company ID
            $companyID = decrypt($companyID);
            $this->dispatch(new SyncDeliverectProducts($companyID));
            return response()->json(null, 204);
        } catch (\Exception $e) {
            LOG::alert($e->getMessage());
        }
    }

    /**
     * Register Delieverct Location Data To POS
     * @param int $companyID Encrypted tenant ID
     * @return json contains sync products url and create oreders webhook url
     */
    function registerPos($companyID)
    {
        try {
            return $this->deliverectService->registerPos($companyID);
        } catch (\Exception $e) {
            LOG::alert($e->getMessage());
        }
    }

    /**
     * Map Delieverect Order Types Using Hash Table
     * @param int orderTypeID
     * @return string orderType
     */
    function mapDeliverectOrderTypes($orderTypeID)
    {
        try {
            $orderTypesMap = [
                '1' => 'Pickup',
                '2' => 'Delivery',
                '3' => 'Eat in',
            ];
            return $orderTypesMap[$orderTypeID];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Cancel order and invoice in pos after the order is cancelled on deliverect.
     * @param int $companyID Encrypted tenant ID
     */
    function cancelOrder($companyID)
    {
        $companyID = decrypt($companyID);
        $company = company($companyID);
        $company->makeCurrent();

        $request = Request()->all();

        $documentId = optional(DocumentOptions::where('key', 'deliverect_channel_order_display_id')->where('value', $request['channelOrderDisplayId'])->first())->document_id;

        $order = Document::find($documentId);

        event(new DocumentCancelled($order));

        // if there is option for this order change it to cancelled
        $document = Document::find($order->id);
        $document_option = $document->options()->where('key', 'preperation_status')->first();

        if ($document_option) {
            $document_option->update(['value' => 'cancelled']);
            if ($document->created_from == "deliverect::ui") {
                $deliverectService = new DeliverectService();
                $deliverectService->updateDelieverctOrderStatus($document);
            }
        }

        $company->forgetCurrent();
    }
}
