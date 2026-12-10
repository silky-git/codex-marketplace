<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Events\Document\DocumentSent;
use App\Jobs\Document\CreateDocument;
use App\Models\Auth\User;
use App\Models\Common\Company as CommonCompany;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use App\Scopes\Company;
use App\Services\ActivityLogLocalizationService;
use App\Traits\Documents;
use App\Traits\Jobs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Inventory\Models\Warehouse;
use Modules\Marketplace\Helpers\Cart;
use Modules\Marketplace\Http\Requests\OrderRequest;
use Modules\Marketplace\Http\Resources\OrderDetailsResource;
use Modules\Marketplace\Http\Resources\OrderResource;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Marketplace\Http\Resources\OrderTrackingDetailsResource;
use Modules\Marketplace\Http\Traits\OrderTrait;
use Modules\Marketplace\Models\Address;
use Modules\SalesPurchaseOrders\Events\Confirmed;
use Modules\Woocommerce\Http\Controllers\Auth;
use function Composer\Autoload\includeFile;
use function PHPUnit\Framework\isEmpty;
use Modules\Marketplace\Http\Traits\GeneralTrait;
use Modules\SalesPurchaseOrders\Notifications\SendDocumentMail;
use Modules\SalesPurchaseOrders\Notifications\SendDocumentNotification;
use Spatie\Activitylog\Models\Activity;

class OrderController extends Controller
{
    use Jobs;
    use GeneralTrait;
    use OrderTrait;
    use Documents;

    protected $activityLogLocalizationService;

    public function __construct(ActivityLogLocalizationService $activityLogLocalizationService)
    {
        $this->activityLogLocalizationService = $activityLogLocalizationService;
    }

    public function index()
    {
        $purchaseOrders = Document::withoutGlobalScope('warehouses')->type('purchase-order')->get();
        $data = OrderResource::collection($purchaseOrders);
        return $data;
    }
    public function show($id)
    {
        $order = Document::withoutGlobalScope('warehouses')->find($id);
        return new OrderDetailsResource($order);
    }

    public function store(OrderRequest $request)
    {
        $vendors = $request->except('payment_method', 'address_id');
        foreach ($vendors as $key => $vendor) {
            $address_ids = $this->getItemsAddressDistinctForEachOrder($vendor);
            foreach ($address_ids as $address_id) {

                $address = Address::withoutGlobalScope('App\Scopes\Company')->find($address_id);
                $temp = $vendor;

                $cartReference = \DB::table('carts')
                    ->where('user_id', user()->id)
                    ->whereNotNull('reference')
                    ->value('reference');

                $temp['estimate_reference'] = $cartReference;

                $temp['items'] = $this->getItems($temp['items'], $address_id);
                $temp["document_number"]            =               $this->getNextDocumentNumber('purchase-order');
                $temp['items'] = $this->createOrIncrementItemQuantity($temp['items']);
                $temp['contact_phone'] = $address['phone'];
                $temp['contact_address'] = $address['address'];
                $temp['contact_country'] = $address['country_name'];
                $temp['contact_state'] = $address['state'];
                $temp['contact_zip_code'] = $address['zip_code'];
                $temp['contact_city'] = $address['city_name'];

                $response1 = $this->ajaxDispatch(new CreateDocument($temp));
                $temp["document_number"]            =               $this->getNextDocumentNumber('bill');
                $temp["type"]            =               "bill";
                $temp["status"]            =               'received';
                $temp['order_number']    =  $temp["document_number"];
                $response2 = $this->ajaxDispatch(new CreateDocument($temp));
                $temp['items'] = $this->getItems($vendor['items'], $address_id);;
                foreach ($temp['items'] as $tkey => $item) {
                    $item = $this->getItemById($item['item_id'])?->getTranslations('name') ?? ['en-GB' => $item['name'] ?? '', 'ar-SA' => $item['name'] ?? ''];
                    $temp['items'][$tkey]['name'] = $item;
                }
                unset($temp['order_number']);
                unset($temp['status']);

                $temp['related_purchase_order_id'] = $response1['data']['id'] ?? null;

                $sales_created = $this->createSalesOrder($key, $temp);
            }
        }
        (new Cart(user()))?->empty();
        return $this->successResponse([], 200, "Order Created Successfully");
    } //end store


    public function createSalesOrder($key, $order)
    { //create sales document for each item owner(vendor) with distinct
        foreach ($order['items'] as $itemKey => $item) {
            $name = $this->getItemById($item['item_id'])?->getTranslations('name') ?? ['en-GB' => $item['name'] ?? '', 'ar-SA' => $item['name'] ?? ''];
            $order['items'][$itemKey]['name'] = $name;
        }
        $documentCategory = Category::withoutGlobalScope('App\Scopes\Company')->where('company_id', $key)->income()->first();
        $contact = $this->createContact($key); //create contact(from current company) with type customer for each vendor
        $order['document_number'] = $this->getNextDocumentNumber('sales-order');
        if (!empty($order['estimate_reference'])) {
            $order['order_number'] = $order['estimate_reference'];
        }
        $order['type'] = 'sales-order';
        $order['company_id'] = $key;
        $order['status'] = 'draft';
        $order['contact_id'] = $contact['id'];
        $order['contact_name'] = $contact['name'];
        $order['contact_email'] = $contact['email'];
        $order['category_id'] = $documentCategory->id;
        $response = $this->ajaxDispatch(new CreateDocument($order));
        $this->markSalesSent($response['data']['id']);
        $order['document_number'] = $this->getNextDocumentNumber('invoice');
        $order['order_number'] = $response['data']['document_number'];
        $order['type'] = 'invoice';
        $response2 = $this->ajaxDispatch(new CreateDocument($order));
        $this->markInvoiceSent($response2['data']['id']);


        return true;
    } //end createSalesOrder



    public function getVendorsIds()
    { //get all items vendor id with distinct
        $vendorIDs = [];
        $items = user()->cart->map(function ($product) {
            return [
                'item_id'           => $product->item_id,
            ];
        });
        foreach ($items as $single) {
            $item = Item::withoutGlobalScope('App\Scopes\Company')->find($single['item_id']);
            if (!in_array($item->company_id, $vendorIDs, true)) {
                array_push($vendorIDs, $item->company_id);
            }
        }
        return $vendorIDs;
    } //end getVendorsIds





    public function checkIfOrderItemIsNotEmpty($order)
    {

        if (empty($order['items'])) {
            return false;
        } else {
            return true;
        }
    }

    public function getItemsAddressDistinctForEachOrder($vendor_order)
    {
        $address_ids = [];

        foreach ($vendor_order['items'] as $item) {
            if (!in_array($item['address_id'], $address_ids, true)) {
                array_push($address_ids, $item['address_id']);
            }
        }
        return $address_ids;
    }

    public function getItems($items, $address_id)
    {
        foreach ($items as $key => $item) {
            if (isset($item['address_id']) && ($item['address_id'] != $address_id)) {
                unset($items[$key]);
            }
        }
        return $items;
    }


    public function markSalesSent($id)
    {
        $docmment = Document::withoutGlobalScope(Company::class)->find($id);
        $this->markSent($docmment);
        $docmment->status = 'invoiced';
        $docmment->save();
        $this->make_item_qnty_reserved($id);
    }
    public function markInvoiceSent($id)
    {
        $docmment = Document::withoutGlobalScope(Company::class)->find($id);
        event(new DocumentSent($docmment));
    }

    /**
     * Mark the sales order as sent.
     *
     * @param \Modules\SalesPurchaseOrders\Models\SalesOrder\Model $salesOrder
     *
     */
    public function markSent(Document $salesOrder)
    {
        event(new DocumentSent($salesOrder));
        $this->emailSalesOrder($salesOrder);
    }


    public function make_item_qnty_reserved($id)
    {
        $itemsIds = \DB::table('document_items')->where('document_id', $id)->pluck('item_id');
        $docemnt_items = \DB::table('document_items')->where('document_id', $id)->get();
        $invItems = \DB::table('inventory_items')->whereIn('item_id', $itemsIds)->get();
        foreach ($invItems as $item) {
            foreach ($docemnt_items as $ditem) {
                if ($ditem->item_id == $item->item_id) {
                    \DB::table('inventory_items')->where('id', $item->id)->update([
                        'reserved_stock' => $item->reserved_stock  +  $ditem->quantity,
                        'opening_stock' => $item->opening_stock  -  $ditem->quantity
                    ]);
                }
            }
        }
    }
    /**
     * Download the PDF file of sales order.
     *
     * @param Document $salesOrder
     */
    public function emailSalesOrder(Document $salesOrder)
    {
        if (!empty($salesOrder->contact_email)) {
            // $salesOrder->contact->notify(new SendDocumentMail($salesOrder));
            $company = CommonCompany::withoutGlobalScope('App\Scopes\Company')->where('id', $salesOrder->company_id)->first();
            $user = $company->users()->first();
            if ($user) {
                $user->notify(new SendDocumentNotification($salesOrder));
            }
        }
    }

    /**
     * return order tracking details.
     *
     * @param string $hashedOrderId
     */
    public function trackOrderDetails($hashedOrderId)
    {
        $order = Document::withoutGlobalScopes()->findOrFail(decrypt($hashedOrderId));

        $steps = [
            'draft'     => trans('marketplace::order.status.created'),
            'invoiced'  => trans('marketplace::order.status.paid'),
            'paid'      => trans('marketplace::order.status.paid'),
            'shipped'   => trans('marketplace::order.status.shipped'),
            'delivery'  => trans('marketplace::order.status.out_for_delivery'),
            'completed' => trans('marketplace::order.status.completed')
        ];

        $order['current_tracking_status'] = $steps[$order->status] ?? trans('marketplace::order.status.created');

        $order['activity_logs'] = Activity::forSubject($order)->get()->map(function ($log) {
            $log->localized_description = $this->activityLogLocalizationService->getLocalizedString($log->description);
            return $log;
        });

        return new OrderTrackingDetailsResource($order);
    }

    private function getItemById($itemId=null)
    {
        $item = Item::withoutGlobalScopes()->find($itemId);

        return !empty($item) ? $item : null;

    }
}
