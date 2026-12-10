<?php

namespace Modules\Pos\Http\Controllers;

use App\Models\Document\Document;
use Exception;
use Throwable;
use App\Traits\Documents;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Abstracts\Http\Controller;
use App\Events\Document\DocumentPrinting;
use Illuminate\Support\Facades\Validator;
use Modules\Pos\Notifications\OrderReceipt;
use Illuminate\Support\Facades\Notification;
use Picqer\Barcode\BarcodeGeneratorPNG;

class OrderReceipts extends Controller
{
    use Documents;

    public function __construct()
    {
        //
    }

    public function show(Order $order)
    {
        $barcode = $this->barcode($order->document_number);

        return view('pos::orders.receipt', compact('order', 'barcode'));
    }

    public function print(Order $order)
    {
        $barcode = $this->barcode($order->document_number);

     return   $view = view('pos::orders.receipt', [
            'order' => $order,
            'print' => true,
            'barcode' => $barcode,
        ]);

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    public function pdf(Order $order)
    {
        event(new DocumentPrinting($order));

        $html = view('pos::orders.receipt', compact('order'))->render();
        //$html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
        require 'vendor/autoload.php';
        $obj = new \ArPHP\I18N\Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p)-1; $i >= 0; $i-=2) {
            $arStr   = substr($html, $p[$i-1], $p[$i] - $p[$i-1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i-1], $p[$i] - $p[$i-1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        //$pdf->setPaper('A4', 'portrait');

        $file_name = $this->getDocumentFileName($order);

        return $pdf->download($file_name);
    }

    public function email(Order $order, Request $request)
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
            Notification::route('mail', $request->get('email'))->notify(new OrderReceipt($order));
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

    public function lastOrder(){
        $receipt = Document::type('pos-order')->latest()->firstOrFail();
        $barcode = $this->barcode($receipt->document_number);
        $order = $receipt;
        return view('pos::orders.receipt', compact('order', 'barcode'));
    }
}
