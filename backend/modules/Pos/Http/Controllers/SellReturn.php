<?php

namespace Modules\Pos\Http\Controllers;

use Exception;
use Throwable;
use Carbon\Carbon;
use App\Traits\Transactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Models\Order;
use Illuminate\Support\Facades\URL;
use App\Abstracts\Http\ApiController;
use Modules\Pos\Jobs\CreateSellReturn;
use Picqer\Barcode\BarcodeGeneratorPNG;
use App\Models\Document\Document as Doc;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use Modules\CreditDebitNotes\Models\CreditNote;
use Modules\Pos\Http\Resources\SellReturnOrder;
use Modules\Pos\Http\Requests\CreateSellReturnRequest;
use Modules\CreditDebitNotes\Models\CreditNote as Document;
use Modules\CreditDebitNotes\Notifications\CreditNote as CreditNotification;


class SellReturn extends ApiController
{
    use Transactions;

    /**
     * Get invoice details.
     *
     * @param Reqeust $request
     * @return Response
     */
    public function getInvoice(Request $request){

        $return = [];
        $order = Order::with('contact', 'transactions', 'totals')->where("document_number", $request->invoiceNumber)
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
                    $item->returned_qty = max(array_sum($return[$item->item_id]["quantity"]), 0);
                }

                return $item;
            });
        }

        return response()->json([
            'status'                => 200,
            "error"                 => false,
            'success'               => true,
            'order'                 => new SellReturnOrder($order),
        ]);
    }


    /**
     * Create credit note.
     *
     * @param Request $request
     * @return Response
     */
    public function createCredit(CreateSellReturnRequest $request){

        $response = $this->ajaxDispatch(new CreateSellReturn($request));

        if ($response['success']) {

            $response['data']["share_url"] = URL::signedRoute('signed.invoices.show', [$response['data']["id"]]);

            $response['data']["order_date"] = Carbon::parse(json_decode($response['data']["issued_at"]))->format('Y/m/d H:i');

            $response['message'] = trans('messages.success.added', ['type' => trans_choice('pos::general.orders', 1)]);
            
            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    
    }


    /**
     * Print credit note receipt
     * @param Doc $credit_note
     *
     */
    public function print(Doc $credit_note)
    {   
        $credit_note['logo'] = company()->image_url;
        
        $barcode = $this->barcode($credit_note->document_number);

        $view = view('pos::orders.credit', [
            'order' => $credit_note,
            'print' => true,
            'barcode' => $barcode,
        ]);

        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * view credit note receipt
     * @param Doc $credit_note
     *
     */
    public function view(Doc $credit_note)
    {   
        $credit_note['logo'] = company()->image_url;

        $barcode = $this->barcode($credit_note->document_number);
        
      return  $view = view('pos::orders.credit', [
            'order' => $credit_note,
            'barcode' => $barcode,
        ]);
        

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }


    /**
     * Email credit note receipt
     * @param Doc $credit_note
     * @param Request $request
     * 
     * @return Response
     *
     */
    public function email(Document $credit_note, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'bail|required|email',
        ], [
            'required' => trans('pos::validation.required'),
        ]);

        if ($validator->fails()) {
            return response([
                'error'   => true,
                'message' => $validator->getMessageBag()->messages()['email'][0],
            ]);
        }
        
        try {
            Notification::route('mail', $request->get('email'))->notify(new CreditNotification($credit_note, 'credit_note_new_customer', false));
        } catch (Exception | Throwable $e) {
            return response([
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }

        return response([
            'success' => true,
            'message' => 'Email has been sent',
        ]);

    }

    public function barcode($code)
    {
        $barcode  = new BarcodeGeneratorPNG();
        $barcode  = base64_encode($barcode->getBarcode($code, $barcode::TYPE_CODE_128, 1, 20));

        return  "data:image/png;base64," . $barcode ;
    }


}
