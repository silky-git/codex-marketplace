<?php

namespace Modules\PayTabs\Http\Controllers;

use Carbon\Carbon;
use App\Scopes\Company;
use App\Traits\Transactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Document\Document;
use App\Abstracts\Http\Controller;
// use Paytabscom\Laravel_paytabs\Facades\paypage;
// use Modules\Paytabs\Services\PayPage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use Modules\Paytabs\Services\PayPage;
use App\Events\Document\PaymentReceived;
use Modules\PayTabs\Models\PaymentGatewayResponse;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Models\Common\Company as CompanyModel;


class Main extends ApiController
{
    use Transactions;

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function show(Request $request)
    {
        // TODO: currenly supporting json response only
        $document = Document::where("document_number", $request->order_id)->doesntHave('transactions')->first();

        if (!$document) {
            return response()->json(
                [
                    'error' => true,
                    'success' => false,
                    'status' => null,
                    "status" => "error",
                    "message" => "Document not found or already paid",
                    'data' => null,
                ]
            );
        }

        return response()->json(
            [
                'error' => false,
                'success' => true,
                'status' => null,
                "status" => "success",
                "pay_link" => URL::signedRoute('signed.pay-tabs.get-signed-url', [$document->id]),
                "message" => "Document found",
                'data' => null,
            ]
        );
    }

    /**
     * get signed url for paytabs
     * @param $order_id
     * @return Paytab Gateway
     */
    public function getSignedUrl($order_id = "", Request $request)
    {
        if (setting("pay-tabs.enabled") != "1") {
            return $this->respondWithError("PayTabs is not enabled", 500);
        }

        // TODO: currenly supporting json response only
        if (!$request->hasValidSignature()) {
            return response()->json([
                'error' => true,
                'success' => false,
                'status' => null,
                "status" => "error",
                "message" => "Invalid signature",
                'data' => null,
            ]);
        }

        $document = Document::where("id", $order_id)->where('status', '=', 'sent')->doesntHave('transactions')->first();
        if (!$document) {
            return response()->json(
                [
                    'error' => true,
                    'success' => false,
                    'status' => null,
                    "status" => "error",
                    "message" => "Document not found or already paid",
                    'data' => null,
                ]
            );
        }


        $PayPage = new PayPage();
        return  $PayPage->sendPaymentCode('all')
            ->sendTransaction('sale')
            ->sendCart($document->id, $document->amount, $document->type . "---" . $document->document_number)
            ->sendCustomerDetails(
                $document->contact_name,
                $document->contact_email,
                $document->contact_phone,
                $document->contact_address,
                $document->contact_city,
                $document->contact_state,
                $document->contact_country,
                $document->contact_zip_code,
                $request->ip()
            )
            ->sendURLs(route(config("paytabs.return_url")), route(config("paytabs.callback_url", ["company_id" => company_id()])))
            ->sendLanguage('en')
            ->sendHideShipping(true)
            ->create_pay_page();
    }

    /**
     * Payment Recived call back
     *
     * @param Request $request
     * @return Response
     */
    public function paymentRecived(Request $request)
    {

        try {
            // laravel transaction
            \DB::beginTransaction();

            $bodyContent = json_decode($request->getContent(), true);

            if (!empty($bodyContent)) {
                $request = (clone request());
                $data = [];

                $data['tran_ref'] = $bodyContent['tran_ref'];
                $data['merchant_id'] = $bodyContent['merchant_id'];
                $data['cart_id'] = $bodyContent['cart_id'];
                $data['tran_date'] = Carbon::parse($bodyContent["payment_result"]['transaction_time'])->format('Y-m-d H:i:s') ?? null;
                $data['response'] = json_encode($bodyContent);

                $document = Document::withOutGlobalScope(Company::class)->where("id",  $data['cart_id'])->first();
                $data['company_id'] = $document->company_id;
                $data['document_number'] = $document->document_number;

                PaymentGatewayResponse::create($data);
                company($document->company_id)->makeCurrent();

                //add new filed to request account_id
                $bodyContent['account_id'] = setting("pos.general.card_account_id");
                $bodyContent['type'] = "income";

                $request->replace(
                    [
                        "amount" => $bodyContent["cart_amount"],
                        "document_id" => $data["cart_id"],
                        "category_id" => $document->category_id,
                        "currency_code" => $document->currency_code,
                        "currency_rate" => $document->currency_rate,
                        "type" => in_array($document->type, ["purchase-order", "bill", "debit-note"]) ? "expense" : "income",
                        "description" => "",
                        "payment_method" => "offline-payments.bank_card.pos",
                        "paid_at" => Carbon::now()->format("Y-m-d"),
                        "currency" => '',
                        "number" => $this->getNextTransactionNumber()
                    ]
                );


                $document->status = "paid";
                $document->save();

                $transaction = $this->dispatch(new CreateBankingDocumentTransaction($document, $request));

                CompanyModel::forgetCurrent();


                // transaction commit
                \DB::commit();
            }
        } catch (\Exception $e) {
            // transaction rollback
            \DB::rollBack();
            info("pytab reuqest error", [$request->all()]);
            Log::error("paytabs recived...".$e->getFile(). "---". $e->getLine(), [$e->getMessage(),]);
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('pay-tabs::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}



// {
//     "cart_id": "ORD-01292",
//     "tran_ref": "TST2302200636740",
//     "ipn_trace": "IPNS0002.63CD0D9E.00011CBA",
//     "tran_type": "Sale",
//     "profile_id": 93937,
//     "tran_class": "ECom",
//     "tran_total": "32.24",
//     "cart_amount": "32.24",
//     "merchant_id": 42346,
//     "payment_info": {
//         "card_type": "Credit",
//         "expiryYear": 2023,
//         "card_scheme": "Visa",
//         "expiryMonth": 3,
//         "payment_method": "Visa",
//         "payment_description": "4000 00## #### 0002"
//     },
//     "cart_currency": "SAR",
//     "tran_currency": "SAR",
//     "payment_result": {
//         "avs_result": " ",
//         "cvv_result": " ",
//         "response_code": "G82750",
//         "response_status": "A",
//         "response_message": "Authorised",
//         "transaction_time": "2023-01-22T10:19:10Z"
//     },
//     "cart_description": "pos-order---ORD-01292",
//     "customer_details": {
//         "ip": "2a02:9b0:1:5e4c:e485:9364:ab3c:e613",
//         "zip": "123",
//         "city": "sakask",
//         "name": "عميل ضيف",
//         "email": "jkkk@hjmj.com",
//         "state": "01",
//         "country": "SA",
//         "street1": "jjsjjs"
//     }
// }
