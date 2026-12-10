<?php

namespace App\Http\Controllers\Banking;

use ArPHP\I18N\Arabic;
use Illuminate\Support\Str;
use App\Models\Banking\Account;
use App\Models\Banking\Transfer;
use App\Models\Setting\Currency;
use App\Abstracts\Http\Controller;
use App\Jobs\Banking\CreateTransfer;
use App\Jobs\Banking\DeleteTransfer;
use App\Jobs\Banking\UpdateTransfer;
use App\Exports\Banking\Transfers as Export;
use App\Imports\Banking\Transfers as Import;
use App\Http\Requests\Banking\Transfer as Request;
use App\Http\Requests\Common\Import as ImportRequest;
use Illuminate\Database\Eloquent\Builder;

class Transfers extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
{
    $search = request('search');
    $isFilterCommand = false;

    $query = Transfer::with(
        'expense_transaction', 'expense_transaction.account', 'income_transaction', 'income_transaction.account'
    );

    if ($search && !empty(trim($search))) {
        $cleanSearch = trim($search, ' "\'');
        $isFilterCommand = Str::contains($cleanSearch, ':');
    }

    if ($search && !$isFilterCommand) {

        $lowerCleanSearch = strtolower($cleanSearch);
        $likeTerm = '%' . $lowerCleanSearch . '%';

        $query->where(function (Builder $q) use ($likeTerm) {
            $q->whereHas('expense_transaction', function($subQuery) use ($likeTerm) {
                $subQuery->where('description', 'LIKE', $likeTerm);
            })
            ->orWhereHas('income_transaction', function($subQuery) use ($likeTerm) {
                $subQuery->where('description', 'LIKE', $likeTerm);
            })
            ->orWhereHas('expense_account', function ($subQuery) use ($likeTerm) {
                $subQuery->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm])
                  ->orWhere('name', 'LIKE', $likeTerm);
            })
            ->orWhereHas('income_account', function ($subQuery) use ($likeTerm) {
                $subQuery->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm])
                  ->orWhere('name', 'LIKE', $likeTerm);
            });
        });

        if (request()->has('dropdown') || request()->ajax()) {
            $transfers = $query->get();
        } else {
            $transfers = $query
                ->leftJoin(
                    'transactions',
                    'transfers.expense_transaction_id',
                    '=',
                    'transactions.id'
                )
                ->orderByDesc('transactions.paid_at')
                ->select('transfers.*')
                ->paginate((int) request()->get('limit', 25));
        }

    } else {
        $transfers = $query->collect(['expense_transaction.paid_at' => 'desc']);
    }

    return $this->response('banking.transfers.index', compact('transfers'));
}
    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show(Transfer $transfer)
    {
        return view('banking.transfers.show', compact('transfer'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $accounts = Account::enabled()->orderBy('name')->get()->pluck('title', 'id');

        $currency = Currency::where('code', setting('default.currency'))->first();

        return view('banking.transfers.create', compact('accounts', 'currency'));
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
        $response = $this->ajaxDispatch(new CreateTransfer($request));

        if ($response['success']) {
            $response['redirect'] = route('transfers.show', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('general.transfers', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('transfers.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Transfer $transfer
     *
     * @return Response
     */
    public function duplicate(Transfer $transfer)
    {
        $clone = $transfer->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.transfers', 1)]);

        flash($message)->success();

        return redirect()->route('transfers.show', $clone->id);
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
        $response = $this->importExcel(new Import, $request, trans_choice('general.transfers', 2));

        if ($response['success']) {
            $response['redirect'] = route('transfers.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['banking', 'transfers']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Transfer  $transfer
     *
     * @return Response
     */
    public function edit(Transfer $transfer)
    {
        $accounts = Account::enabled()->orderBy('name')->get()->pluck('title', 'id');

        $currency_code = ($transfer->expense_transaction->account) ? $transfer->expense_transaction->account->currency_code : setting('default.currency');

        $currency = Currency::where('code', $currency_code)->first();

        return view('banking.transfers.edit', compact('transfer', 'accounts', 'currency'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  $id
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(Transfer $transfer, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateTransfer($transfer, $request));

        if ($response['success']) {
            $response['redirect'] = route('transfers.show', $transfer->id);

            $message = trans('messages.success.updated', ['type' => trans_choice('general.transfers', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('transfers.edit', $transfer->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $id
     *
     * @return Response
     */
    public function destroy(Transfer $transfer)
    {
        $response = $this->ajaxDispatch(new DeleteTransfer($transfer));

        $response['redirect'] = route('transfers.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('general.transfers', 1)]);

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
        return $this->exportExcel(new Export, trans_choice('general.transfers', 2));
    }

    /**
     * Print the transfer.
     *
     * @param  Transfer $transfer
     *
     * @return Response
     */
    public function printTransfer(Transfer $transfer)
    {
        event(new \App\Events\Banking\TransferPrinting($transfer));

        $view = view($transfer->template_path, compact('transfer'));

        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * Download the PDF file of transfer.
     *
     * @param  Transfer $transfer
     *
     * @return Response
     */
    public function pdfTransfer(Transfer $transfer)
    {
        event(new \App\Events\Banking\TransferPrinting($transfer));

        $currency_style = true;

        $html = view($transfer->template_path, compact('transfer', 'currency_style'));
        $html = $html->render();
        $html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $html);
        //$html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
        $obj = new Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p)-1; $i >= 0; $i-=2) {
            $arStr   = substr($html, $p[$i-1], $p[$i] - $p[$i-1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i-1], $p[$i] - $p[$i-1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        //$pdf->setPaper('A4', 'portrait');

        $file_name = trans_choice('general.transfers', 1) . '-' . Str::slug($transfer->id, '-', language()->getShortCode()) . '-' . time() . '.pdf';

        return $pdf->download($file_name);
    }
}
