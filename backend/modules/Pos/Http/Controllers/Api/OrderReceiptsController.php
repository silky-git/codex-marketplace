<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Exception;
use Throwable;
use App\Traits\Documents;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Events\Document\DocumentPrinting;
use Illuminate\Support\Facades\Validator;
use Modules\Pos\Notifications\OrderReceipt;
use Illuminate\Support\Facades\Notification;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Modules\Pos\Http\Resources\ReceiptDateiledResource;
use App\Models\Document\Document;
use Storage;

class OrderReceiptsController extends ApiController
{
    use Documents;

    public function __construct()
    {
        //
    }

    public function show(Order $receipt)
    {
        $barcode = $this->barcode($receipt->document_number);
        $order = $receipt;
        $pdf=$this->pdf($order->id);
        return $this->respond(['value'=>view('pos::orders.receipt', compact('order', 'barcode'))->render(),'view_pdf'=>asset('public/doc_pdf/'.'pos-receipt-'.$receipt->id.'.pdf')]) ;
    }

    public function barcode($code)
    {
        $barcode  = new BarcodeGeneratorPNG();
        $barcode  = base64_encode($barcode->getBarcode($code, $barcode::TYPE_CODE_128, 1, 20));

        return  "data:image/png;base64," . $barcode ;
    }

    public function showBase64(Order $receipt)
    {
        $width = request()->get('width', setting('pos.general.printer_paper_size'));
        $barcode = $this->barcode($receipt->document_number);

        $order = $receipt;
        $html = view('pos::orders.receipt', compact('order', 'barcode', 'width'))->render();
        $base64 = base64_encode($html);

        return $this->respond($base64);
    }

    public function pdf($id)
    {
        $receipt=Order::find($id);
        $barcode = $this->barcode($receipt->document_number);

        $order = $receipt;
        $width = 250;
        $html = view('pos::orders.receipt', compact('order','barcode','width'))->render();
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

      // $pdf->setPaper('A4', 'portrait');

        $file_name = $this->getDocumentFileName($order);
    
        $pdf->save(public_path('doc_pdf/').'pos-receipt-'.$receipt->id.'.pdf');
        return $pdf->download($file_name);
    }

    public function getDetailed($id){
        $receipt = Document::find($id);
        $barcode = $this->barcode($receipt->document_number);
        $order = $receipt;
        $order['barcode']=$barcode;
        return $this->respond(new ReceiptDateiledResource($order));
    }

    // public function toImage($id)
    // {
    //     $receipt=Order::find($id);
    //     $order = $receipt;
    //     $barcode = $this->barcode($receipt->document_number);

    //     $width = 80;
    //     $html = view('pos::orders.receipt', compact('order','barcode','width'))->render();
    //     $pathToImage=public_path('doc_pdf/').'pos-receipt-'.$id.'.png';
    //     Browsershot::html($html)
    //     ->setScreenshotType('jpeg', 100)
    //     ->fullPage()
    //     ->save($pathToImage);
    // }


    
    // public function email(Order $receipt, Request $request)
    // {
    //     $order = $receipt;
        
    //     $validator = Validator::make($request->all(), [
    //         'email' => 'bail|required|email',
    //     ], [
    //         'required' => trans('pos::validation.required'),
    //     ]);

    //     if ($validator->fails()) {
    //         return response([
    //             'error'   => true,
    //             'message' => $validator->getMessageBag()->messages()['email'][0],
    //         ]);
    //     }

    //     try {
    //         Notification::route('mail', $request->get('email'))->notify(new OrderReceipt($order));
    //     } catch (Exception | Throwable $e) {
    //         return response([
    //             'error'   => true,
    //             'message' => $e->getMessage(),
    //         ]);
    //     }

    //     return response([
    //         'success' => true,
    //         'message' => 'Email has been sent',
    //     ]);
    // }
}
