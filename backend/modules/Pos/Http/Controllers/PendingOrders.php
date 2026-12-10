<?php

namespace Modules\Pos\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Models\Order;
use App\Models\Document\Document;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\URL;
use App\Jobs\Document\DeleteDocument;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Modules\Pos\Jobs\CreatePendingOrder;
use Modules\Pos\Jobs\UpdatePendingOrder;
use Modules\Pos\Http\Resources\OrderResource;
use Modules\Pos\Jobs\CreatePendingOrderPayment;

class PendingOrders extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $orders = Order::where('status', 'pending')
                    ->with('contact', 'transactions')
                    ->collect(['document_number' => 'desc']);

        $orders = OrderResource::collection($orders);

        return response()->json($orders);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request): JsonResponse
    {
        if ($request->items) {
            if($request->has("pending_order_id") && !empty($request->pending_order_id)){
                $response = $this->ajaxDispatch(new UpdatePendingOrder($request));
              
            }else{
                $response = $this->ajaxDispatch(new CreatePendingOrder($request));
            }

            if ($response['success']) {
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

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function showOrder(Document $order)
    {
        $order = new OrderResource($order);

        return response()->json($order);
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function getReceipt(Order $order)
    {
        return view('pos::orders.receipt', compact('order'));
    }

    /**
     * Get the specified resource for barcode.
     *
     * @param $code
     * @return Response
     */
    public function barcode($code)
    {
        $barcode  = new BarcodeGeneratorPNG();
        $barcode  = base64_encode($barcode->getBarcode($code, $barcode::TYPE_CODE_128, 1, 20));

        return  "data:image/png;base64," . $barcode ;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy(Order $order): JsonResponse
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

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function makePayment(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreatePendingOrderPayment($request));

        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            flash($message)->success();
        } else {
            $message = $response['message'];
            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Save As pending orders after editing.
     *
     * @param int $id
     * @return Response
     */
    public function saveAsPending(Request $request)
    {
        $order = Order::where('status', 'pending')
                        ->type('pos-order')
                        ->where('id', $request->document_id)->first();

        if(isset($document)){
            $this->ajaxDispatch(new DeleteDocument($order));
        }

        if ($request->items) {
            $response = $this->ajaxDispatch(new CreatePendingOrder($request));

            if ($response['success']) {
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


}
