<?php

namespace Modules\Pos\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Modules\Pos\Jobs\CreateOrder;
use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use Modules\Pos\Http\Requests\CreateOrderRequest;
use Modules\PayTabs\Models\PaymentGatewayResponse;

class PaytabsController extends ApiController
{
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

    /**
     * get payment status
     * @param int $id
     * @return Response
     */
    public function getPaymentStatus($id): JsonResponse
    {
        $response = PaymentGatewayResponse::where('cart_id', $id)->first();

        if ($response) {
            return $this->respond($response);
        }

        return $this->respondWithError("No Payment Found", 500);
    }
}
