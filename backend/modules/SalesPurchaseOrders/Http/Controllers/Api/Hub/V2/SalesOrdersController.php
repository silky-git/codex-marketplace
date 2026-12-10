<?php

namespace Modules\SalesPurchaseOrders\Http\Controllers\Api\Hub\V2;


use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\SalesOrderResource;
use App\Http\Requests\Document\Document as Request;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DeleteDocument;
use Modules\SalesPurchaseOrders\Models\SalesOrder\Model as Document;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Illuminate\Http\Request as BaseRequest;
use App\Http\Requests\Document\Document as DocumentRequest;
use App\Traits\Documents;
use App\Events\Document\DocumentSent;
use Modules\SalesPurchaseOrders\Events\Confirmed;
use App\Events\Document\DocumentCancelled;





class SalesOrdersController extends Controller
{
    use Documents;
    public function index()
    {
        $search = request('search');

        // $query = Document::with(['contact', 'items', 'totals']);
        $query = Document::sales()->with(['contact', 'items', 'totals', 'extra_param']);

        if ($search && !empty(trim($search))) {
            $lowerSearch = strtolower(trim($search, ' "\''));
            $query->where(function($q) use ($lowerSearch) {
                $q->where('document_number', 'LIKE', '%' . $lowerSearch . '%')
                ->orWhereHas('contact', function($sub) use ($lowerSearch) {
                    $sub->where('name', 'LIKE', '%' . $lowerSearch . '%');
                });
            });
        }

        $limit = (int) request()->get('limit', setting('default.list_limit', '25'));
        $salesOrders = $query->paginate($limit);

        return SalesOrderResource::collection($salesOrders)->additional([
            'message' => 'Sales Orders retrieved successfully.'
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $request->merge(['type' => Document::TYPE]);

        $headerCategoryId = $request->input('category_id');


        if ($request->has('items')) {
            $items = array_map(function ($item) use ($headerCategoryId) {
                if (!isset($item['category_id'])) {
                    $item['category_id'] = $headerCategoryId;
                }
                return $item;
            }, $request->input('items'));

            $request->merge(['items' => $items]);
        }

        $input = $request->all();
        unset($input['amount'], $input['totals']);
        $request->replace($input);

        $response = $this->ajaxDispatch(new CreateDocument($request));

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => trans('messages.success.added', ['type' => trans_choice('sales-purchase-orders::general.sales_orders', 1)]),
                'data' => new SalesOrderResource($response['data'])
            ]);
        }

        return response()->json($response, 400);
    }


    public function show($id)
    {
    $salesOrder = Document::sales()
        ->with(['contact', 'items', 'totals', 'extra_param'])
        ->find($id);

    if (!$salesOrder) {
        return response()->json(['message' => 'Sales Order not found.'], 404);
    }

    $quotation = \Modules\Estimates\Models\Estimate::where('document_number', $salesOrder->order_number)->first();
    if ($quotation) {
        $salesOrder->quotation_id = $quotation->id;
    }

    $currency = \App\Models\Setting\Currency::where('code', $salesOrder->currency_code)->first();

    foreach ($salesOrder->totals_sorted as $document_total) {
        $salesOrder->{$document_total->code} = $document_total->amount;
    }

    $total_formatted = money($salesOrder->total, $currency->code, true)->format();
    $salesOrder->grand_total = money($total_formatted, $currency->code)->getAmount();

    if (!empty($salesOrder->paid)) {
        $salesOrder->grand_total = round($salesOrder->total - $salesOrder->paid, $currency->precision);
    }

    return (new SalesOrderResource($salesOrder))->additional([
        'message' => 'Sales Order retrieved successfully.'
    ]);
    }

    public function update($id, BaseRequest $baseRequest): JsonResponse
    {
        $salesOrder = Document::sales()
            ->where('company_id', company_id())
            ->find($id);

        if (!$salesOrder) {
            return $this->notFoundResponse('Sales Order not found.');
        }

        if ($salesOrder->fulfillment && $salesOrder->fulfillment->status !== DocumentFulfillmentsStatus::PENDING->value) {
            return $this->errorResponses(trans('sales-purchase-orders::general.fulfillment_not_pending_error'), 422);
        }

    request()->merge([
        'type' => request()->input('type', $salesOrder->type),
        'contact_id' => request()->input('contact_id', $salesOrder->contact_id),
        'contact_name' => request()->input('contact_name', $salesOrder->contact_name),
        'company_id' => $salesOrder->company_id,
    ]);

    request()->route()->setParameter('sales_order', $salesOrder);
    request()->route()->setParameter('document', $salesOrder);

    $request = DocumentRequest::createFrom($baseRequest);
    $request->setContainer(app())->setMethod('PATCH');

    $headerCategoryId = $request->input('category_id');
    if ($request->has('items')) {
        $items = array_map(function ($item) use ($headerCategoryId) {
            if (!isset($item['category_id'])) {
                $item['category_id'] = $headerCategoryId;
            }
            return $item;
        }, $request->input('items'));

        $request->merge(['items' => $items]);
        request()->merge(['items' => $items]);
    }

    setting()->setExtraColumns(['company_id' => $salesOrder->company_id]);

    $request->validateResolved();

    $input = $request->all();
    unset($input['amount'], $input['totals']);
    $request->replace($input);

    $response = $this->ajaxDispatch(new UpdateDocument($salesOrder, $request));

    if ($response['success']) {
        return $this->successResponses(
            new SalesOrderResource($response['data']),
            'Sales Order updated successfully.'
        );
    }

        return $this->errorResponses($response['message']);
    }


    public function destroy($id): JsonResponse
    {
        $salesOrder = Document::sales()
            ->where('company_id', company_id())
            ->find($id);

        if (!$salesOrder) {
            return $this->notFoundResponse('Sales Order not found.');
        }

        $response = $this->ajaxDispatch(new DeleteDocument($salesOrder));

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => trans('messages.success.deleted', ['type' => trans_choice('sales-purchase-orders::general.sales_orders', 1)])
            ]);
        }

        return response()->json($response, 400);
    }


    public function convertToInvoice($id): JsonResponse
    {
        $salesOrder = Document::sales()->find($id);

        if (!$salesOrder) {
            return $this->errorResponses('Sales Order not found.', 404);
        }

        if ($salesOrder->status == 'invoiced') {
            return $this->errorResponses(trans('sales-purchase-orders::sales_orders.messages.already_invoiced'), 422);
        }

        $data = $salesOrder->toArray();
        unset($data['amount'], $data['totals']);

        $data['document_number'] = $this->getNextDocumentNumber(\App\Models\Document\Document::INVOICE_TYPE);
        $data['status']          = 'draft';
        $data['issued_at']       = now()->format('Y-m-d');
        $data['due_at']          = now()->format('Y-m-d');
        $data['order_number']    = $salesOrder->document_number;
        $data['type']            = \App\Models\Document\Document::INVOICE_TYPE;

        $items = [];
        foreach ($salesOrder->items as $documentItem) {
            $itemArray = $documentItem->toArray();
            $itemArray['total'] = abs($documentItem->total);

            $items[] = $itemArray;
        }
        $data['items'] = $items;

        $data['amount_without_tax'] = $salesOrder->amount_without_tax / 2;

        $request = new \App\Http\Requests\Document\Document();
        $request->merge($data);

        $response = $this->ajaxDispatch(new \App\Jobs\Document\CreateDocument($request));

        if ($response['success']) {
            $salesOrder->update(['status' => 'invoiced']);

            return $this->successResponses(
                new \App\Http\Resources\Document\Document($response['data']),
                'Converted to Invoice successfully.'
            );
        }

        return $this->errorResponses($response['message']);
    }


    public function convertToPurchaseOrder($id): JsonResponse
    {
        $salesOrder = Document::sales()->find($id);

        if (!$salesOrder) {
            return $this->errorResponses('Sales Order not found.', 404);
        }

        $data = $salesOrder->toArray();

        unset($data['amount'], $data['totals'], $data['contact_email']);

        $type = \Modules\SalesPurchaseOrders\Models\PurchaseOrder\Model::TYPE;

        $data['document_number']    = $this->getNextDocumentNumber($type);
        $data['status']             = 'draft';
        $data['issued_at']          = now()->format('Y-m-d');
        $data['due_at']             = now()->format('Y-m-d');
        $data['order_number']       = $salesOrder->document_number;
        $data['type']               = $type;
        $data['amount_without_tax'] = $salesOrder->amount_without_tax / 2;

        $items = [];
        foreach ($salesOrder->items as $documentItem) {
            $itemData = $documentItem->toArray();

            $item = \App\Models\Common\Item::find($documentItem->item_id);

            if ($item && $item->sale_price == $documentItem->price) {
                $itemData['price'] = $item->purchase_price;
            }

            $itemData['total'] = abs($documentItem->total);
            $items[] = $itemData;
        }
        $data['items'] = $items;

        $request = new \App\Http\Requests\Document\Document();
        $request->merge($data);

        $response = $this->ajaxDispatch(new \App\Jobs\Document\CreateDocument($request));

        if ($response['success']) {
            return $this->successResponses(
                new \App\Http\Resources\Document\Document($response['data']),
                'Converted to Purchase Order successfully.'
            );
        }

        return $this->errorResponses($response['message']);
    }


    public function getSalesOrders(): JsonResponse
    {
        $request = request();

        if (!$request->has('direction')) {
            $request->merge(['direction' => 'desc']);
        }
        if (!$request->has('sort')) {
            $request->merge(['sort' => 'issued_at']);
        }

        $query = Document::sales()->with(['contact', 'transactions', 'items']);

        if (isVendor()) {
            $query->withoutGlobalScope('warehouses');
        }

        $salesOrders = $query->collect(['document_number' => 'desc']);

        $salesOrders->getCollection()->transform(function ($order) {
            $itemTotal = $order->items->sum(function($item) {
                return abs($item->total);
            });

            if ($order->amount_without_tax != $itemTotal && $itemTotal > 0) {
                $order->amount_without_tax = $itemTotal;
            }

            return $order;
        });

        return response()->json($salesOrders);
    }

    public function markSent($id): JsonResponse
    {
        $salesOrder = Document::sales()->find($id);

        if (!$salesOrder) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        event(new DocumentSent($salesOrder));

        return response()->json([
            'success' => true,
            'message' => trans('documents.messages.marked_sent', [
                'type' => trans('sales-purchase-orders::general.sales_orders')
            ]),
            'data' => $salesOrder
        ]);
    }


    public function markConfirmed($id): JsonResponse
    {
        $salesOrder = Document::sales()->find($id);

        if (!$salesOrder) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        event(new Confirmed($salesOrder));

        return response()->json([
            'success' => true,
            'message' => trans('documents.messages.marked_as', [
                'type'   => trans_choice('sales-purchase-orders::general.sales_orders', 1),
                'status' => \Illuminate\Support\Str::lower(trans('sales-purchase-orders::sales_orders.statuses.confirmed')),
            ]),
            'data' => $salesOrder
        ]);
    }


    public function markCancelled($id): JsonResponse
    {
        $salesOrder = Document::sales()->find($id);

        if (!$salesOrder) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        event(new DocumentCancelled($salesOrder));

        return response()->json([
            'success' => true,
            'message' => trans('documents.messages.marked_cancelled', [
                'type' => trans_choice('sales-purchase-orders::general.sales_orders', 1)
            ]),
            'data' => $salesOrder
        ]);
    }

}
