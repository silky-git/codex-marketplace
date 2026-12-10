<?php

namespace Modules\Pos\Http\Controllers;

use Carbon\Carbon;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Pos\Jobs\CreateOrder;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\Document\DeleteDocument;
use App\Models\Document\DocumentItem;
use Illuminate\Http\RedirectResponse;
use Modules\Pos\Imports\OrdersImport;
use Modules\Pos\Services\OrdersService;
use Modules\Pos\Models\Order as Document;
use App\Events\Document\DocumentCancelled;
use Modules\Pos\Services\DeliverectService;
use Modules\Pos\Models\ExhibitionsIntegration;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Http\Resources\Common\ActivityLogResource;
use App\Models\Document\Document as CommonDocument;
use App\Services\ActivityLogLocalizationService;
use App\Services\ExhibitionDispatchesService;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\DocumentItem as InventoryDocumentItem;
use Modules\Pos\Jobs\CreateOrderTransactions;
use Modules\Pos\Jobs\NewRegisterSale;
use Spatie\Activitylog\Models\Activity;
use Modules\CreditDebitNotes\Models\CreditNote;

class Orders extends Controller
{
    public $orderService;
    public $activityLogLocalizationService;
    public function __construct(OrdersService $orderService, ActivityLogLocalizationService $activityLogLocalizationService)
    {
        $this->middleware('preventDirectAccess')->only(['edit', 'delete']);
        $this->middleware('subscription:invoices')->only('store');
        $this->orderService = $orderService;
        $this->activityLogLocalizationService = $activityLogLocalizationService;
    }

    public function index()
    {
        $data = $this->getSearchData(request());

        $orders = Document::where('status', 'not like', 'suspend')->with('contact', 'transactions')->whereHas('transactions', function ($q) use ($data) {
            if (isset($data['payment_method'])) {
                return $q->where('payment_method', $data['payment_method']);
            } elseif (isset($data['not payment_method'])) {
                return $q->where('payment_method', '!=', $data['not payment_method'] ?? null);
            }
        })->collect(['document_number' => 'desc']);

        return $this->response('pos::orders.index', compact('orders'));
    }

    public function getSearchData($request)
    {
        $data = [];
        $searchString = $request['search'] ?? '';

        if ($searchString) {
            $normalizedString = str_replace("not ", "", $searchString);
            $parts = explode(" ", $normalizedString);

            foreach ($parts as $part) {
                $explodedPart = explode(":", $part, 2);

                if (count($explodedPart) === 2) {
                    list($key, $value) = $explodedPart;

                    if (strpos($key, "no ") === 0) {
                        $key = substr($key, 3);
                        $value = "no " . $value;
                    }

                    $data[$key] = $value;
                }
            }
        }

        return $data;
    }

    public function store(Request $request): JsonResponse
    {
        if ($request->items) {
            if ($request->has("PENDING_ORDER_ID") && !empty($request->PENDING_ORDER_ID)) {
                // delete the pending order if it exists
                $order = Document::find($request->PENDING_ORDER_ID);
                $document_items = $order->items()->get();
                foreach ($document_items as $document_item) {
                    $warehouse_id = InventoryDocumentItem::where('document_id', $order->id)
                        ->where('document_item_id', $document_item->id)
                        ->value('warehouse_id');
                    $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)
                        ->where('item_id', $document_item->item_id)
                        ->first();
                    $inventory_item->reserved_stock -= $document_item->quantity;
                    $inventory_item->save();
                }

                $this->ajaxDispatch(new DeleteDocument($order));
            }
            $response = $this->ajaxDispatch(new CreateOrder($request));

            if ($response['success']) {
                if ($request->has("payments") && $request['payments'][0]['type'] == "pay-tabs" && setting("pay-tabs.enabled") != "1") {
                    $response['data']["pay_link"] = URL::signedRoute('signed.pay-tabs.get-signed-url', [$response['data']['id']]);
                }
                $response['data']["share_url"] = URL::signedRoute('signed.invoices.show', [$response['data']["id"]]);
                $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');
                $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            }
        } else {
            $response = [
                'status'   => null,
                'success'  => false,
                'error'    => true,
                'message'  => trans('messages.error.no_items'),
                'data'     => null,
                'redirect' => null,
            ];
        }
        return response()->json($response);
    }

    public function show(Document $order)
    {
        $order->load('transactions');
        // Get Order Totals

        // dd($order->creditNoteDocuments);
        foreach ($order->totals_sorted as $order_total) {
            $order->{$order_total->code} = $order_total->amount;
        }

        $currency_code = $order->currency_code;
        $total = money($order->total, $currency_code, true)->format();
        $order->grand_total = money($total, $currency_code)->getAmount();
        $val = (string) setting('pos.exhibition.enable_exhibition_integration', 0);
        $enableExhibitionDispatch = in_array($val, ['true', '1'], true);

        return $this->response('pos::orders.show', compact('order', 'enableExhibitionDispatch'));
    }

    public function markCancelled(Document $order): RedirectResponse
    {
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

        $message = trans('pos::orders.messages.marked_cancelled', ['type' => trans_choice('pos::general.orders', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    public function destroy(Document $order): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteDocument($order));

        $response['redirect'] = route('pos.orders.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('pos::general.orders', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
    public function getSuspendsList()
    {
        $orders = Document::where('status', 'suspend')->collect();
        $orderItem = [];
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItem['taxes'] = '';
            $orderItem['date'] = date('Y-m-d h:i:s', strtotime($order->created_at));
            $orderItem['name'] = $order->contact_name;
            $orderItem['customer_id'] = $order->contact_id;
            $orderItem['media'] = [];
            $orderItem['tax_ids'] = [];
            $orderItem['pos_barcode'] = ['code' => ""];
            $orderItem['category'] = [['name' => "N/A"], ['item_id' => 1]];
            $orderItem['sku'] = null;
            $orderItem['ean_upc_barcode'] = '';
            $orderItem['id'] = $order->id;
            $orderItem['category_id'] = $order->category_id;
            $orderItem['description'] = $order->notes;
            $orderItem['quantity'] = 0;
            $orderItem['price'] = 0;
            foreach ($order->items as $orderQuantity) {
                $orderItem['items'][] = ['document_id' => $orderQuantity->document_id, 'item_id' => $orderQuantity->item_id, 'name' => $orderQuantity->name, 'quantity' => $orderQuantity->quantity, 'price' => $orderQuantity->price, 'sale_price_with_tax' => $orderQuantity->item->sale_price_with_tax, 'tax_ids' => $orderQuantity->item->tax_ids, 'taxes' => $orderQuantity->item->taxes, 'img' => $orderQuantity->item->img];
                $orderItem['quantity'] += $orderQuantity->quantity;
                $orderItem['price'] += $orderQuantity->quantity * $orderQuantity->price;
            }
            array_push($orderItems, $orderItem);
        }
        return response()->json($orderItems);
    }

    /**
     * Mark the invoice status as accepted.
     *
     * @param  $documentId
     *
     * @return Response
     */
    public function makeStatusAccepted($documentId)
    {
        $document = Document::find($documentId);

        $document_option = $document->options()->where('key', 'preperation_status')->first();

        if ($document_option) {
            $document_option->update(['value' => 'accepted']);
            if ($document->created_from == "deliverect::ui") {
                $deliverectService = new DeliverectService();
                $deliverectService->updateDelieverctOrderStatus($document);
            }
        }


        $message = trans('documents.messages.make_status_accepted', ['type' => trans_choice('general.pos_orders', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Mark the invoice status as finalized.
     *
     * @param  $documentId
     *
     * @return Response
     */
    public function makeStatusFinalized($documentId)
    {
        $document = Document::find($documentId);

        $document_option = $document->options()->where('key', 'preperation_status')->first();

        if ($document_option) {
            $document_option->update(['value' => 'finalized']);
            if ($document->created_from == "deliverect::ui") {
                $document->status = "finalized";
                $document->save();
                $deliverectService = new DeliverectService();
                $deliverectService->updateDelieverctOrderStatus($document);
            }
        }

        $message = trans('documents.messages.make_status_finalized', ['type' => trans_choice('general.pos_orders', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Mark the invoice status as cancelled.
     *
     * @param  $documentId
     *
     * @return Response
     */
    public function makeStatusCancelled($documentId)
    {
        $order = Document::find($documentId);

        event(new DocumentCancelled($order));

        $message = trans('documents.messages.make_status_cancelled', ['type' => trans_choice('general.pos_orders', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Import the specified resource.
     *
     * @param  ImportRequest  $request
     *
     * @return Response
     */
    public function import(ImportRequest $request)
    {
        $file = $request->file('import');
        $response = [];
        $excelData = Excel::toArray(new OrdersImport, $file);
        $orders = $this->orderService->formatOrdersExcelSheetData($excelData);
        DB::beginTransaction();
        foreach ($orders as $order) {
            $order['issued_at'] = $order['order']['issued_at'] ?? Carbon::now();
            $order['due_at'] = $order['order']['issued_at'] ?? Carbon::now();
            $order['sync_at'] = $order['order']['sync_at'] ?? null;
            $order['discount'] = $order['order']['discount'] ?? null;
            $order['created_by'] = $order['order']['created_by'] ?? auth()->user()->id;
            $order["document_number"] = $order['order']['document_number'] ?? null;

            /**
             * replace the main http request that contains array of orders with the current request
             *  because Modules\Inventory\Observers\Document\DocumentItem will use this request
             */
            request()->replace($order);

            $response = $this->ajaxDispatch(new CreateOrder($order));
        }


        if ($response['success']) {
            DB::commit();
            $response['redirect'] = route('pos.orders.index');
            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            flash($response['message'])->success();
        } else {
            DB::rollBack();
            $response['redirect'] = route('pos.orders.index', ['pos', 'orders']);
            $response['message'] = trans('messages.error.no_items');
            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function ordersList()
    {
        $query = Document::withCreditNotes()->where('status', 'not like', 'suspend')
            ->with('contact', 'transactions', 'items')->leftJoin('document_options', function ($join) {
                $join->on('documents.id', '=', 'document_options.document_id')
                    ->where('document_options.key', 'order_type');
            })->select('*', 'document_options.value as order_type', 'document_options.id as option_id', 'documents.id as id');


        // Apply filtering conditions
        if (request()->has('contact_id')) {
            $query->where('contact_id', request('contact_id'));
        }

        if (request()->has('contact_name')) {
            $query->where('contact_name', 'like', '%' . request('contact_name') . '%');
        }

        if (request()->has('document_number')) {
            $query->where('document_number', 'like', '%' . request('document_number') . '%');
        }

        if (request()->has('keyword')) {
            $keyword = request('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('document_number', 'like', "%$keyword%")
                    ->orWhere('contact_name', 'like', "%$keyword%");
            });
        }

        if (request()->has('start_date')) {
            $query->where('documents.created_at', '>=', Carbon::parse(request('start_date'))->format('Y-m-d H:i:s'));
        }

        if (request()->has('end_date')) {
            $query->where('documents.created_at', '<=', Carbon::parse(request('end_date'))->format('Y-m-d H:i:s'));
        }

        if (request()->has('start_time')) {
            $query->whereTime('documents.created_at', '>=', Carbon::parse(request('start_time'))->format('H:i'));
        }

        if (request()->has('end_time')) {
            $query->whereTime('documents.created_at', '<=', Carbon::parse(request('end_time'))->format('H:i'));
        }

        if (request()->has('sort_by') && request()->has('sort_type')) {
            $sortBy = request('sort_by');
            $sortType = request('sort_type');

            if ($sortBy === 'payment_methods') {
                $query->whereHas('transactions', function ($q) use ($sortType) {
                    return $q->orderBy('payment_method', $sortType);
                });
            } else {
                $query->orderBy($sortBy, $sortType);
            }
        }

        $orders = $query->orderBy('issued_at', 'desc')->paginate();

        $orders->getCollection()->transform(function ($order) {
            if ($order->type == 'credit-note') {
                $order->amount = -$order->amount;
            }

            // Calculate returned quantities for pos-order items
            if ($order->type == 'pos-order' && $order->items) {
                $refundOrders = CreditNote::with('items')
                    ->where("order_number", $order->document_number)
                    ->get()
                    ->toArray();

                $returnedQtys = [];
                foreach ($refundOrders as $refundOrder) {
                    foreach ($refundOrder['items'] as $item) {
                        if (!isset($returnedQtys[$item['item_id']])) {
                            $returnedQtys[$item['item_id']] = 0;
                        }
                        $returnedQtys[$item['item_id']] += $item['quantity'];
                    }
                }

                $order->items->map(function ($item) use ($returnedQtys) {
                    $item->returned_qty = $returnedQtys[$item->item_id] ?? 0;
                    return $item;
                });
            }

            return $order;
        });

        return response()->json($orders);
    }

    public function storePayment($documentId, Request $request)
    {
        $document = CommonDocument::findOrFail($documentId);
        $orderTransaction = $this->ajaxDispatch(new CreateOrderTransactions($document, $request));
        $saleRegister = $this->ajaxDispatch(new NewRegisterSale($document, $request));

        return response()->json($saleRegister);
    }

    public function getOrderActivityLogs($documentId)
    {
        $document = CommonDocument::findOrFail($documentId);
        $activities = Activity::forSubject($document)->get()->map(function ($log) {
            $log->localized_description = $this->activityLogLocalizationService->getLocalizedString($log->description);
            return $log;
        });
        return response()->json(ActivityLogResource::collection(($activities)));
    }
}
