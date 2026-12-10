<?php

namespace Modules\CreditDebitNotes\Http\Controllers;

use Throwable;
use App\Traits\Documents;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use App\Events\Document\DocumentSent;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\UpdateDocument;
use Illuminate\Http\RedirectResponse;
use App\Jobs\Document\DuplicateDocument;
use App\Events\Document\DocumentPrinting;
use App\Events\Document\DocumentCancelled;
use App\Events\Document\DocumentMarkedSent;
use App\Models\Document\Document as InvoiceDocument;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\CreditDebitNotes\Exports\CreditNotes as Export;
use Modules\CreditDebitNotes\Imports\CreditNotes as Import;
use Modules\CreditDebitNotes\Models\SalesDebitNote as Document;
use Modules\CreditDebitNotes\Http\Requests\CreditNote as Request;
use Modules\CreditDebitNotes\Notifications\CreditNote as Notification;

class SalesDebitNotes extends Controller
{
    use Documents;

    public function __construct()
    {
        $this->middleware('preventDirectAccess')->only(['edit', 'delete']);

    }

    public function index()
    {
        $sales_debit_notes = Document::with('contact', 'transactions')->collect(['document_number' => 'desc']);

        return $this->response('credit-debit-notes::sales_debit_notes.index', compact('sales_debit_notes'));
    }

    public function create()
    {
        $invoice_items = collect([]);
        if ($invoice_id = request()->query('invoice', null)) {
            $invoice = \App\Models\Document\Document::SaleDebitNote()->findOrFail($invoice_id);
            $invoice_items = $invoice->items;
        }

        return view('credit-debit-notes::sales_debit_notes.create', compact('invoice_items'));
    }

    public function store(Request $request): JsonResponse
    {
        if($request->items){

            $get_inv_document = InvoiceDocument::withoutGlobalScopes()->where('id', $request->invoice_id)->first();

            //create order_number field in request to store it in the database
            $request->request->add(['order_number' => optional($get_inv_document)->document_number]);

            $response = $this->ajaxDispatch(new CreateDocument($request));

            if ($response['success']) {
                $response['redirect'] = route('credit-debit-notes.sales-debit-notes.show', $response['data']->id);

                $message = trans('messages.success.added', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

                flash($message)->success();
            } else {
                $response['redirect'] = route('credit-debit-notes.sales-debit-notes.create');

                $message = $response['message'];

                flash($message)->error()->important();
            }
        }else{
            $response['redirect'] = route('credit-debit-notes.sales-debit-notes.create');
            $message = trans('messages.error.no_items');
            flash($message)->error()->important();
        }
        return response()->json($response);
    }

    public function show(Document $sales_debit_note)
    {
        

        // Get Credit Note Totals
        foreach ($sales_debit_note->totals_sorted as $credit_note_total) {
            $sales_debit_note->{$credit_note_total->code} = $credit_note_total->amount;
        }

        $currency_code = $sales_debit_note->currency_code;

        $total = money($sales_debit_note->total, $currency_code, true)->format();
        $sales_debit_note->grand_total = money($total, $currency_code)->getAmount();

        if ($sales_debit_note->credit_customer_account) {
            $sales_debit_note->setAttribute('transactions', $sales_debit_note->credits_transactions);
        }
        foreach ($sales_debit_note->transactions as $transaction) {
            $transaction->type = $sales_debit_note->credit_customer_account ? trans('credit-debit-notes::credit_notes.credit') : trans('credit-debit-notes::credit_notes.refund');
        }

        return view('credit-debit-notes::sales_debit_notes.show', compact('sales_debit_note'));
    }

    public function edit(Document $sales_debit_note)
    {
        $sales_debit_note->customer_invoices = $sales_debit_note->contact->invoices()
            ->whereIn('status', ['sent', 'partial', 'paid'])
            ->pluck('document_number', 'id');

        return view('credit-debit-notes::sales_debit_notes.edit', compact('credit_note'));
    }

    public function update(Document $sales_debit_note, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateDocument($sales_debit_note, $request));

        if ($response['success']) {
            $response['redirect'] = route('credit-debit-notes.sales-debit-notes.show', $response['data']->id);

            $message = trans('messages.success.updated', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('credit-debit-notes.sales-debit-notes.edit', $sales_debit_note->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy(Document $sales_debit_note): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteDocument($sales_debit_note));

        $response['redirect'] = route('credit-debit-notes.sales-debit-notes.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function duplicate(Document $sales_debit_note): RedirectResponse
    {
        $clone = $this->dispatch(new DuplicateDocument($sales_debit_note));

        $message = trans('messages.success.duplicated', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

        flash($message)->success();

        return redirect()->route('credit-debit-notes.sales-debit-notes.edit', $clone->id);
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
        $response = $this->importExcel(new Import, $request, trans_choice('general.credit_notes', 2));

        if ($response['success']) {
            $response['redirect'] = route('credit-debit-notes.sales-debit-notes.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['credit-debit-notes', 'credit-notes']);

            flash($response['message'])->error()->important();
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
        return $this->exportExcel(new Export, trans_choice('general.credit_notes', 2));
    }

    public function markSent(Document $sales_debit_note): RedirectResponse
    {
        event(new DocumentMarkedSent($sales_debit_note));

        $message = trans('documents.messages.marked_sent', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    public function markCancelled(Document $sales_debit_note): RedirectResponse
    {
        event(new DocumentCancelled($sales_debit_note));

        $message = trans('documents.messages.marked_cancelled', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Sent by email the PDF file of the credit note.
     *
     * @param Document $sales_debit_note
     *
     * @return RedirectResponse
     * @throws Throwable
     */
    public function emailSalesDebitNote(Document $sales_debit_note)
    {
        if (empty($sales_debit_note->contact_email)) {
            return redirect()->back();
        }

        // Notify the customer
        $sales_debit_note->contact->notify(new Notification($sales_debit_note, 'credit_note_new_customer', true));

        event(new DocumentSent($sales_debit_note));

        flash(trans('documents.messages.email_sent', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]))->success();

        return redirect()->back();
    }

    public function printSalesDebitNote(Document $sales_debit_note): string
    {
        event(new DocumentPrinting($sales_debit_note));

        $credit_note = $sales_debit_note;

        $view = view($sales_debit_note->template_path, compact('credit_note'));
        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    public function pdfSalesDebitNote(Document $sales_debit_note)
    {
        event(new DocumentPrinting($sales_debit_note));

        $currency_style = true;

        $credit_note = $sales_debit_note;

        $html = view($sales_debit_note->template_path, compact('credit_note', 'currency_style'))->render();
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

        $file_name = $this->getDocumentFileName($sales_debit_note);

        return $pdf->download($file_name);
    }
}
