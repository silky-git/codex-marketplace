<?php

namespace App\Http\Controllers\Purchases;

use ArPHP\I18N\Arabic;
use App\Traits\Documents;
use App\Models\Document\Document;
use App\Abstracts\Http\Controller;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Exports\Purchases\Bills as Export;
use App\Imports\Purchases\Bills as Import;
use App\Http\Requests\Document\Document as Request;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Models\Common\Company;
use Illuminate\Support\Facades\Bus;
use Modules\Inventory\Jobs\TransferOrders\TransferOrderTransferred;
use Modules\Inventory\Models\TransferOrder;

class Bills extends Controller
{
    use Documents;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'import');
    }

    /**
     * @var string
     */
    public $type = Document::BILL_TYPE;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    public function index()
{
    $bills = Document::bill()->with('contact', 'transactions')->collect(['issued_at' => 'desc']);

    return $this->response('purchases.bills.index', compact('bills'));
}

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function show(Document $bill)
    {
        return view('purchases.bills.show', compact('bill'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('purchases.bills.create');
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
        if ($request->items) {
            $response = $this->ajaxDispatch(new CreateDocument($request));

            if ($response['success']) {
                $response['redirect'] = route('bills.show', $response['data']->id);

                $message = trans('messages.success.added', ['type' => trans_choice('general.bills', 1)]);

                flash($message)->success();
            } else {
                $response['redirect'] = route('bills.create');

                $message = $response['message'];

                flash($message)->error()->important();
            }
        } else {
            $response['redirect'] = route('bills.create');
            $message = trans('messages.error.no_items');
            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function duplicate(Document $bill)
    {
        $clone = $this->dispatch(new DuplicateDocument($bill));

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.bills', 1)]);

        flash($message)->success();

        return redirect()->route('bills.edit', $clone->id);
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
        $response = $this->importExcel(new Import, $request, trans_choice('general.bills', 2));

        if ($response['success']) {
            $response['redirect'] = route('bills.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['purchases', 'bills']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function edit(Document $bill)
    {
        return view('purchases.bills.edit', compact('bill'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Document $bill
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(Document $bill, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateDocument($bill, $request));

        if ($response['success']) {
            $response['redirect'] = route('bills.show', $response['data']->id);

            $message = trans('messages.success.updated', ['type' => trans_choice('general.bills', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('bills.edit', $bill->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $bill
     *
     * @return Response
     */
    public function destroy(Document $bill)
    {
        $response = $this->ajaxDispatch(new DeleteDocument($bill));

        $response['redirect'] = route('bills.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('general.bills', 1)]);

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
        return $this->exportExcel(new Export, trans_choice('general.bills', 2));
    }

    /**
     * Mark the bill as received.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function markReceived(Document $bill)
    {
        event(new \App\Events\Document\DocumentReceived($bill));

        $message = trans('documents.messages.marked_received', ['type' => trans_choice('general.bills', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Mark the bill as cancelled.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function markCancelled(Document $bill)
    {
        event(new \App\Events\Document\DocumentCancelled($bill));

        $message = trans('documents.messages.marked_cancelled', ['type' => trans_choice('general.bills', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    /**
     * Print the bill.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function printBill(Document $bill)
    {
        $bill = $this->prepareBill($bill);

        $view = view($bill->template_path, compact('bill'));

        return $view->render();
        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * Download the PDF file of bill.
     *
     * @param  Document $bill
     *
     * @return Response
     */
    public function pdfBill(Document $bill)
    {
        $bill = $this->prepareBill($bill);

        $currency_style = true;

        $html = view($bill->template_path, compact('bill', 'currency_style'));
        $html = $html->render();
        $html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $html);
        //$html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
        $obj = new Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p) - 1; $i >= 0; $i -= 2) {
            $arStr   = substr($html, $p[$i - 1], $p[$i] - $p[$i - 1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i - 1], $p[$i] - $p[$i - 1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        $file_name = $this->getDocumentFileName($bill);
        return $pdf->download($file_name);
    }

    protected function prepareBill(Document $bill)
    {
        $paid = 0;

        foreach ($bill->transactions as $item) {
            $amount = $item->amount;

            if ($bill->currency_code != $item->currency_code) {
                $item->default_currency_code = $bill->currency_code;

                $amount = $item->getAmountConvertedFromDefault();
            }

            $paid += $amount;
        }

        $bill->paid = $paid;

        $bill->template_path = 'purchases.bills.print';

        return $bill;
    }

    /**
     * Mark the sale order as received from the recievied invoice number.
     *
     * @param  Document $bill
     *
     * @return Response
     */

    public function markSaleOrderReceived($saleOrderNumber)
    {
        try {
            $saleOrderRelatedPoId = Document::withoutGlobalScope('App\Scopes\Company')->where('type', 'sales-order')->where('document_number', $saleOrderNumber)->first()?->related_purchase_order_id;
            $transferOrder = TransferOrder::withoutGlobalScope('App\Scopes\Company')->where('transfer_order_number', $saleOrderNumber)->first();

            if (isset($transferOrder)) {
                $company = Company::withoutGlobalScope('App\Scopes\Company')->where('id', $transferOrder->company_id)->first();
                $company->makeCurrent();
                Bus::dispatchNow(new TransferOrderTransferred($transferOrder->id));
                Company::forgetCurrent();
                return response()->json(trans('messages.success.added', ['type' => trans_choice('inventory::general.transfer_orders', 1)]));
            } elseif (isset($saleOrderRelatedPoId)) {
                $bill = Document::withoutGlobalScope('App\Scopes\Company')->where('type', 'bill')->where('related_purchase_order_id', $saleOrderRelatedPoId)->first();
                $company = Company::withoutGlobalScope('App\Scopes\Company')->where('id', $bill->company_id)->first();
                $company->makeCurrent();
                event(new \App\Events\Document\DocumentReceived($bill));
                Company::forgetCurrent();
                return response()->json(trans('documents.messages.marked_received', ['type' => trans_choice('general.bills', 1)]));
            }

            return response()->json('Not Found');
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), $e->getFile());
        }
    }
}
