<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Jobs\Document\DeleteDocument;
use App\Models\Common\Item;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Pos\Http\Requests\Api\CreateImportSuspendOrderRequest;
use Modules\Pos\Jobs\CreateBulkSuspendOrders;
use Modules\Pos\Jobs\CreateOrder;
use Modules\Pos\Models\Order as Document;

class OrderSuspends extends ApiController
{

    public function __construct()
    {
        $this->middleware('permission:read-pos-api-suspended-order')->only('index', 'show');
        $this->middleware('permission:create-pos-api-suspended-order')->only('store', 'import');
        $this->middleware('permission:delete-pos-api-suspended-order')->only('destroy');
    }

    public function index()
    {
        $orderItem = $orderItems = [];

        $orders = Document::where('status', 'suspend');

        if (request()->has('contact_id')) {
            $orders->where('contact_id', request('contact_id'));
        }

        if (request()->has('contact_name')) {
            $orders->where('contact_name', 'like', '%' . request('contact_name') . '%');
        }

        if (request()->has('document_number')) {
            $orders->where('document_number', 'like', '%' . request('document_number') . '%');
        }

        if (request()->has('keyword') && !is_null(request('keyword'))) {
            $orders->where(function ($query) {
                $keyword = request('keyword');
                $query->where('document_number', 'like', '%' . $keyword . '%')
                    ->orWhere('contact_name', 'like', '%' . $keyword . '%')
                    ->orWhere('contact_phone', 'like', '%' . $keyword . '%')
                    ->orWhere('issued_at', 'like', '%' . $keyword . '%');
            });
        }

        $orders = $orders->orderBy('document_number', 'desc')->paginate();
        $warehouses = collect(user()->warehouses()->pluck('id'))->toArray();

        foreach ($orders as $order) {
            $orderItem['id'] = $order->id;
            $orderItem['order_number'] = $order->document_number;
            $orderItem['date'] = date('Y-m-d h:i:s', strtotime($order->created_at));
            $orderItem['name'] = $order->contact_name;
            $orderItem['customer_id'] = $order->contact_id;
            $orderItem['notes'] = $order->notes;
            $orderItem['quantity'] = 0;
            $orderItem['price'] = 0;

            foreach ($order->items as $orderQuantity) {
                $orderItem['items'][] = [
                    'document_id' => $orderQuantity->document_id,
                    'item_id' => $orderQuantity->item_id,
                    'name' => $orderQuantity->name,
                    'quantity' => $orderQuantity->quantity,
                    'price' => $orderQuantity->price,
                    'sale_price_with_tax' => $orderQuantity->item->sale_price_with_tax,
                    'tax_ids' => $orderQuantity->item->tax_ids,
                    'taxes' => $orderQuantity->item->taxes,
                    'img' => $orderQuantity->item->img,
                    'inclusive_tax_percentage' => $orderQuantity->item->inclusive_tax_percentage ?? 0,
                    'allow_cashier_to_override_sale_price' => setting('pos.general.allow_cashier_to_override_sale_price_in_pos'),
                    'tax_percentage' => $orderQuantity->item->tax_percentage,
                    'in_stock' =>  $orderQuantity->item->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') != 0 ?? false,
                    'stock_level' =>  $orderQuantity->item->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') ?? 0,
                ];
                $orderItem['quantity'] += $orderQuantity->quantity;
                $orderItem['price'] += $orderQuantity->quantity * $orderQuantity->price;
            }
            array_push($orderItems, $orderItem);
        }

        return $this->respond($orderItems);
    }

    public function show($id)
    {
        $orderItem = [];

        $order = Document::whereId($id)->where('status', 'suspend')->first();
        $warehouses = collect(user()->warehouses()->pluck('id'))->toArray();

        if (!$order instanceof Document) {
            return $this->respondNotFound();
        }

        $orderItem['id'] = $order->id;
        $orderItem['date'] = date('Y-m-d h:i:s', strtotime($order->created_at));
        $orderItem['name'] = $order->contact_name;
        $orderItem['customer_id'] = $order->contact_id;
        $orderItem['notes'] = $order->notes;
        $orderItem['quantity'] = 0;
        $orderItem['price'] = 0;

        foreach ($order->items as $orderQuantity) {
            $orderItem['items'][] = [
                'document_id' => $orderQuantity->document_id,
                'item_id' => $orderQuantity->item_id,
                'name' => $orderQuantity->name,
                'quantity' => $orderQuantity->quantity,
                'price' => $orderQuantity->price,
                'sale_price_with_tax' => $orderQuantity->item->sale_price_with_tax,
                'tax_ids' => $orderQuantity->item->tax_ids,
                'taxes' => $orderQuantity->item->taxes,
                'img' => $orderQuantity->item->img,
                'inclusive_tax_percentage' => $orderQuantity->item->inclusive_tax_percentage ?? 0,
                'allow_cashier_to_override_sale_price' => setting('pos.general.allow_cashier_to_override_sale_price_in_pos'),
                'tax_percentage' => $orderQuantity->item->tax_percentage,
                'in_stock' =>  $orderQuantity->item->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') != 0 ?? false,
                'stock_level' =>  $orderQuantity->item->inventory()->whereIn("warehouse_id",$warehouses)->sum('opening_stock') ?? 0,
            ];
            $orderItem['quantity'] += $orderQuantity->quantity;
            $orderItem['price'] += $orderQuantity->quantity * $orderQuantity->price;
        }

        return $this->respond($orderItem);
    }

    public function destroy($id)
    {
        $order = Document::whereId($id)->where('status', 'suspend')->first();

        if (!$order instanceof Document) {
            return $this->respondNotFound();
        }

        $response = $this->ajaxDispatch(new DeleteDocument($order));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $order->document_number]);

            return $this->respond($response, $message);
        }

        return $this->respondWithError($response);
    }

    public function store(Request $request)
    {
        try {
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

            $request['company_id'] = company_id();
            $request['due_at'] = Carbon::now()->format('Y-m-d H:i:s');
            $request['issued_at'] = Carbon::now()->format('Y-m-d H:i:s');
            $request['type'] = 'pos-order';
            $request['status'] = 'suspend';

            $response = $this->ajaxDispatch(new CreateOrder($request));

            Log::error('Suspend Response', $response);

            if ($response['success']) {
                $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');
                $message = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);

                return $this->respond($response, $message);
            }

            return $this->respondWithError($response);
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function import(CreateImportSuspendOrderRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateBulkSuspendOrders($request));
        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            return $this->respondWithMessage($message);
        } else {
            return $this->respondWithError($response);
        }
    }
}
