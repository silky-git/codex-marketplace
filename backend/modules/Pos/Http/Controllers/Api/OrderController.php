<?php

namespace Modules\POS\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;
use Modules\Pos\Jobs\CreateOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use App\Http\Resources\Common\ActivityLogResource;
use App\Jobs\Document\CreateDocumentItem;
use App\Jobs\Document\CreateDocumentItemsAndTotals;
use App\Models\Document\Document as CommonDocument;
use App\Services\ActivityLogLocalizationService;
use Modules\Pos\Jobs\CreateImportOrder;
use Modules\Pos\Jobs\CreateInstantOrder;
use Modules\Pos\Models\Order as Document;
use Modules\Pos\Http\Resources\OrderResource;
use Modules\Pos\Http\Requests\CreateOrderRequest;
use Modules\Pos\Http\Resources\PosLastOrderResource;
use Modules\Pos\Http\Requests\Api\CreateImportOrderRequest;
use Modules\Pos\Jobs\CreateOrderTransactions;
use Modules\Pos\Jobs\NewRegisterSale;
use Modules\Inventory\Models\Item;
use Spatie\Activitylog\Models\Activity;

class OrderController extends ApiController
{
    public $activityLogLocalizationService;

    public function __construct(ActivityLogLocalizationService $activityLogLocalizationService)
    {
        $this->middleware('subscription:invoices')->only('store');
        $this->middleware('register-close')->only("store", "import");
        $this->middleware('permission:read-pos-api-create-sell')->only('index', 'show');
        $this->middleware('permission:create-pos-api-create-sell')->only('store', 'import');
        $this->activityLogLocalizationService = $activityLogLocalizationService;
    }


    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $orders = Document::withCreditNotes()->whereNotIn('status', ["pending"])->with('contact', 'transactions', 'items')
            ->where("created_by", auth()->user()->id);

        if (request()->has('contact_id')) {
            $orders->where('contact_id', request('contact_id'));
        }

        if (request()->has('contact_name') && request('contact_name') != '') {
            $orders->where('contact_name', 'like', '%' . request('contact_name') . '%');
        }

        if (request()->has('document_number') && request('document_number') != '') {
            $orders->where('document_number', 'like', '%' . request('document_number') . '%');
        }

        if (request()->has('keyword') && !empty(request('keyword'))) {
            $orders->where('document_number', 'like', '%' . request('keyword') . '%')
                ->orWhere('contact_name', 'like', '%' . request('keyword') . '%')
                ->orWhere('contact_phone', 'like', '%' . request('keyword') . '%')
                ->orWhere('issued_at', 'like', '%' . request('keyword') . '%');
        }


        // if ((!user()->hasRole('admin') || !user()->hasRole('manager') || !user()->hasRole('accountant'))) {
        //     // \Log::error("User is not admin, manager or accountant", ['user' => auth()->user()->id]);
        //     $orders->where('created_by', auth()->user()->id);
        // }


        $orders = $orders->orderBy('issued_at', 'desc')->paginate();

        $orders->getCollection()->transform(function ($order) {
            if ($order->type == 'credit-note') {
                $order->amount = -$order->amount;
            }
            return $order;
        });
        return $this->respond($orders, __("Successfully retrieved data!"));
    }


    /**
     * Store a newly created resource in storage.
     * @param CreateOrderRequest $request
     * @return Response
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        if (in_array(company_id(), explode(',', env('SELECTED_COMPANIES_FOR_RSA_ENCRYPTION', '117')))) {
            if (isset($request->items)) {
                $request['items'] = array_map(function ($item) {
                    if (empty($item['warehouse_id'])) {
                        $item['warehouse_id'] = optional(Item::where('item_id', $item['item_id'])->where('default_warehouse', 1)->first())->warehouse_id;
                    }
                    $item['quantity'] = rsaDecrypt($item['quantity']);
                    $item['price'] = rsaDecrypt($item['price']);
                    return $item;
                }, $request->items);
            }

            if (isset($request->payments)) {
                $request['payments'] = array_map(function ($payment) {
                    $payment['amount'] = rsaDecrypt($payment['amount']);
                    return $payment;
                }, $request->payments);
            }
        }
        $response = $this->ajaxDispatch(new CreateOrder($request));

        Log::alert("DEBUG ************************ IGNORE IT DEBUG MODE ************************");
        Log::alert($response);
        Log::alert("DEBUG ************************ PAYLOAD ************************");
        Log::alert($request->all());

        if ($response['success']) {
            if ($request->has("payments") && $request['payments'][0]['type'] == "pay-tabs" && setting("pay-tabs.enabled") != "1") {
                $response['data']["pay_link"] = URL::signedRoute('signed.pay-tabs.get-signed-url', [$response['data']['id']]);
            }
            $response['data']["share_url"] = URL::signedRoute('signed.invoices.show', [$response['data']["id"]]);
            $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');
            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);

            // Create Instant Order if instant_order is true
            if ($request->get("instant_order") == true) {

                $document = Document::with('items')->where('id', $response['data']['id'])->first();

                $this->ajaxDispatch(new CreateInstantOrder($document));
            }

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Store a newly created resource in storage.
     * @param CreateImportOrderRequest $request
     * @return Response
     */
    public function import(CreateImportOrderRequest $requests): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateImportOrder($requests));

        if ($response['success']) {

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Document $order)
    {
        // Get Order Totals
        foreach ($order->totals_sorted as $order_total) {
            $order->{$order_total->code} = $order_total->amount;
        }

        $currency_code = $order->currency_code;

        $total = money($order->total, $currency_code, true)->format();
        $order->grand_total = money($total, $currency_code)->getAmount();

        return $this->respond($order, __("Data Found..."));
    }

    /**
     * send paylink url to customer by email or sms
     * @param int $id
     * @return Response
     */
    public function sendPayLink(CreateOrderRequest $request): JsonResponse
    {
        if (setting("pay-tabs.enabled") != "1") {
            return $this->respondWithError("PayTabs is not enabled", 500);
        }

        $request->merge(['status' => 'sent']);

        $response = $this->ajaxDispatch(new CreateOrder($request));

        if ($response['success']) {
            $response['data']["pay_link"] = URL::signedRoute('signed.pay-tabs.get-signed-url', [$response['data']['id']]);
            $response['data']["share_url"] = URL::signedRoute('signed.invoices.show', [$response['data']["id"]]);
            $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');
            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    public function lastOrder()
    {


        $order = Document::latest("id")->first();

        // return $this->respond(($order), __("Data Found..."));


        return $this->respond(new PosLastOrderResource($order), __("Data Found..."));
    }

    public function storePayment($documentId, Request $request)
    {
        $document = CommonDocument::findOrFail($documentId);
        $orderTransaction = $this->ajaxDispatch(new CreateOrderTransactions($document, $request));
        $saleRegister = $this->ajaxDispatch(new NewRegisterSale($document, $request));
        $response = [
            'saleRegister' => $orderTransaction,
            'orderTransaction' => $saleRegister,
        ];
        return $this->respond($response);
    }

    public function getOrderActivityLogs($documentId)
    {
        $document = CommonDocument::findOrFail($documentId);
        $activities = Activity::forSubject($document)->get()->map(function ($log) {
            $log->description = $this->activityLogLocalizationService->getLocalizedString($log->description);
            return $log;
        });
        return $this->respond(ActivityLogResource::collection(($activities)));
    }

    /**
     * Add new items for specific order.
     *
     * @param Document $order
     */
    public function addOrderItem($orderId, Request $request)
    {
        $order = Document::findOrFail($orderId);
        $response = $this->ajaxDispatch(new CreateDocumentItemsAndTotals($order, $request));
        if ($response['success']) {
            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }
}
