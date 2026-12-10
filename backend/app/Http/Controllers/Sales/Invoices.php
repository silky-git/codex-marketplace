<?php

namespace App\Http\Controllers\Sales;

use PDF;
use ArPHP\I18N\Arabic;
use App\Traits\Documents;
use App\Models\Document\Document;
use App\Abstracts\Http\Controller;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Exports\Sales\Invoices as Export;
use App\Imports\Sales\Invoices as Import;
use App\Http\Requests\Document\Document as Request;
use App\Notifications\Sale\Invoice as Notification;
use App\Http\Requests\Common\Import as ImportRequest;

class Invoices extends Controller
{
    use Documents;


    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'store','import');
        $this->middleware('preventDirectAccess')->only(['edit', 'delete']);

    }

    /**
     * @var string
     */
    public $type = Document::INVOICE_TYPE;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $invoices = Document::invoice()->with('contact', 'transactions')->collect(['document_number' => 'desc']);
        

        return $this->response('sales.invoices.index', compact('invoices'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function show(Document $invoice)
    {
        return view('sales.invoices.show', compact('invoice'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('sales.invoices.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if($request->items){
            $response = $this->ajaxDispatch(new CreateDocument($request));

            if ($response['success']) {
                $paramaters = ['invoice' => $response['data']->id];
                if ($request->has('senddocument'))
                {
                    $paramaters['senddocument'] = true;
                }
                $response['redirect'] = route('invoices.show', $paramaters);
                $message = trans('messages.success.added', ['type' => trans_choice('general.invoices', 1)]);
                flash($message)->success();
            } else {
                $response['redirect'] = route('invoices.create');
                $message = $response['message'];
                flash($message)->error()->important();
            }
        }else{
            $response['redirect'] = route('invoices.create');
            $message = trans('messages.error.no_items');
            flash($message)->error()->important();
        }
        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function duplicate(Document $invoice)
    {
        $clone = $this->dispatch(new DuplicateDocument($invoice));

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.invoices', 1)]);

        flash($message)->success();

        return redirect()->route('invoices.edit', $clone->id);
    }

    /**
     * Import the specified resource.
     *
     * @param  ImportRequest  $request
     *
     * @return Response
     */
    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.invoices', 2));

        if ($response['success']) {
            $response['redirect'] = route('invoices.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['sales', 'invoices']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function edit(Document $invoice)
    {
        return view('sales.invoices.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Document $invoice
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(Document $invoice, Request $request)
    {
        if($request->items){
            $response = $this->ajaxDispatch(new UpdateDocument($invoice, $request));

            if ($response['success']) {
                $response['redirect'] = route('invoices.show', $response['data']->id);

                $message = trans('messages.success.updated', ['type' => trans_choice('general.invoices', 1)]);

                flash($message)->success();
            } else {
                $response['redirect'] = route('invoices.edit', $invoice->id);

                $message = $response['message'];

                flash($message)->error()->important();
            }
        }else{
            $response['redirect'] = route('invoices.create');
            $message = trans('messages.error.no_items');
            flash($message)->error()->important();
        }
        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function destroy(Document $invoice)
    {
        $response = $this->ajaxDispatch(new DeleteDocument($invoice));

        $response['redirect'] = route('invoices.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('general.invoices', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('general.invoices', 2));
    }

    /**
     * Mark the invoice as sent.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function markSent(Document $invoice)
    {
        event(new \App\Events\Document\DocumentMarkedSent($invoice));

        $message = trans('documents.messages.marked_sent', ['type' => trans_choice('general.invoices', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Mark the invoice as cancelled.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function markCancelled(Document $invoice)
    {
        event(new \App\Events\Document\DocumentCancelled($invoice));

        $message = trans('documents.messages.marked_cancelled', ['type' => trans_choice('general.invoices', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Download the PDF file of invoice.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function emailInvoice(Document $invoice)
    {
        if (empty($invoice->contact_email)) {
            return redirect()->back();
        }

        // Notify the customer
        $invoice->contact->notify(new Notification($invoice, 'invoice_new_customer', true));

        event(new \App\Events\Document\DocumentSent($invoice));

        flash(trans('documents.messages.email_sent', ['type' => trans_choice('general.invoices', 1)]))->success();

        return redirect()->back();
    }

    /**
     * Print the invoice.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function printInvoice(Document $invoice)
    {
        event(new \App\Events\Document\DocumentPrinting($invoice));

        return $view = view($invoice->template_path, compact('invoice'));

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * Download the PDF file of invoice.
     *
     * @param  Document $invoice
     *
     * @return Response
     */
    public function pdfInvoice(Document $invoice)
    {
        event(new \App\Events\Document\DocumentPrinting($invoice));

        $currency_style = true;

        $html = view($invoice->template_path, compact('invoice', 'currency_style'));
        $html = $html->render();
        $html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $html);

       // $html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
       $obj = new Arabic();
       $p = $obj->arIdentify($html);

       for ($i = count($p)-1; $i >= 0; $i-=2) {
           $arStr   = substr($html, $p[$i-1], $p[$i] - $p[$i-1]);
           $replace =  $obj->utf8Glyphs($arStr);
           $html    = substr_replace($html, $replace, $p[$i-1], $p[$i] - $p[$i-1]);
       }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        $pdf->setPaper('A4', 'portrait');

        $file_name = $this->getDocumentFileName($invoice);
        return $pdf->download($file_name);


        // return $pdf->download($file_name);
    }

    public function showApi(Document $invoice)
    {
        $invoice->load('items');
        return response()->json(['invoice' => $invoice]);
    }
}
