<?php

namespace Modules\POS\Http\Controllers\Api;

use Carbon\Carbon;
use App\Traits\Transactions;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use Modules\Pos\Jobs\CreateRefund;
use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use Modules\Pos\Http\Resources\OrderResource;
use Modules\CreditDebitNotes\Models\CreditNote;
use Modules\Pos\Http\Requests\CreateSellReturnRequest;

class SellReturnController extends ApiController
{
    use Transactions;

    public function __construct()
    {
        $this->middleware('permission:read-pos-api-return-orders')->only('show');
        $this->middleware('permission:create-pos-api-return-orders')->only('store');
    }


    /**
     * Get invoice details.
     *
     * @param Reqeust $request
     * @return Response
     */
    public function show(Request $request)
    {
        $return = [];
        $order = Order::with('contact', 'transactions', 'totals')->where("document_number", $request->ORDER_ID)
            ->whereIn("type", ["pos-order"])->firstOrFail();

        $refundOrder = CreditNote::with('items')->where("order_number", $order->document_number)->get()->toArray();

        if (!empty($refundOrder)) {
            foreach ($refundOrder as $key => $value) {
                foreach ($value['items'] as $key => $item) {
                    $return[$item['item_id']]["quantity"][] = $item['quantity'];
                }

                foreach ($value['totals'] as $total_key => $total) {
                    $return[$order->id][$total['code']][] = $total['amount'];
                }
            }



            $order->items->map(function ($item) use (&$return, $order) {
                if (isset($return[$item->item_id]["quantity"])) {
                    $item->quantity = max($item->quantity - array_sum($return[$item->item_id]["quantity"]), 0);
                }

                $order->totals->map(function ($total) use (&$return, $order) {
                    if (isset($return[$order->id][$total->code])) {
                        $total->amount = max($total->amount - array_sum($return[$order->id][$total->code]), 0);
                    }
                    return $total;
                });

                return $item;
            });
        }


        return $this->respond(new OrderResource($order));
    }

    /**
     * Create credit note.
     *
     * @param Request $request
     * @return Response
     */
    public function store(CreateSellReturnRequest $request)
    {
        \Log::error("CreateSellReturnRequest DEBUG..................", [$request->all()]);
        $response = $this->ajaxDispatch(new CreateRefund($request));

        if ($response['success']) {
            $response['data']["share_url"] = URL::signedRoute('signed.invoices.show', [$response['data']["id"]]);
            $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');
            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }
}
