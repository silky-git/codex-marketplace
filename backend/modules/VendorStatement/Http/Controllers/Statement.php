<?php

namespace Modules\VendorStatement\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\Common\Contact as Request;
use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Models\Banking\Transaction;
use App\Events\Document\DocumentPrinting;
use Modules\VendorStatement\Notifications\SendStatement as Notification;
use Date;

class Statement extends Controller
{

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function show($id)
    {
        $vendor = Contact::where('company_id', company_id())->where('id', $id)->first();
        $dateFrom = setting('vendor-statement.dateFrom') ?? now()->subMonths(2)->format('Y-m-d');
        $dateUntil = setting('vendor-statement.dateUntil') ?? now()->format('Y-m-d');
        return view('vendor-statement::statements.show', compact('vendor', 'dateUntil', 'dateFrom'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Contact $vendor, $id)
    {
        $data = [
            'dateFrom' => request('dateFrom'),
            'dateUntil' => request('dateUntil'),
        ];


        if (strtotime($data['dateUntil']) >= strtotime($data['dateFrom'])) {

            setting()->set('vendor-statement', $data);

            setting()->save();

            $message = trans('messages.success.updated', ['type' => trans_choice('vendor-statement::general.statementDates', 2)]);

            flash($message)->success();
        } else {

            $message = trans('vendor-statement::general.error.dates', ['type' => trans_choice('vendor-statement::general.statementDates', 2)]);

            flash($message)->error();
        }


        $response = [
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => $message,
            'data' => null,
            'redirect' => route('vendor-statement.statement.show', $id),
        ];

        return response()->json($response);
    }

    /**
     * Print the statement.
     *
     * @return Response
     */
    public function printStatement($id)
    {
        $vendor = Contact::where('company_id', company_id())->where('id', $id)->first();
        $dateFrom = setting('vendor-statement.dateFrom') ?? now()->subMonths(2)->format('Y-m-d');
        $dateUntil = setting('vendor-statement.dateUntil') ?? now()->format('Y-m-d');
        return view('vendor-statement::statements.print', compact('vendor', 'dateUntil', 'dateFrom'));
    }

    /**
     * Download the PDF file of statement.
     *
     * @param Document $invoice
     *
     * @return Response
     */
    public function pdfStatement($id)
    {
        $vendor = Contact::where('company_id', company_id())->where('id', $id)->first();
        $dateFrom = setting('vendor-statement.dateFrom') ?? now()->subMonths(2)->format('Y-m-d');
        $dateUntil = setting('vendor-statement.dateUntil') ?? now()->format('Y-m-d');


        $pdf = app('dompdf.wrapper');
        $pdf->loadView('vendor-statement::statements.print', compact('vendor', 'dateUntil', 'dateFrom'));
        $pdf->setPaper('A4');

        return $pdf->download($vendor->name . " " . 'Statement.pdf');
    }

    public function emailStatement($id)
    {
        $vendor = Contact::where('company_id', company_id())->where('id', $id)->first();
        $dateFrom = setting('vendor-statement.dateFrom') ?? now()->subMonths(2)->format('Y-m-d');
        $dateUntil = setting('vendor-statement.dateUntil') ?? now()->format('Y-m-d');

        // Notify the vendor
        $vendor->notify(new Notification($vendor, $dateFrom, $dateUntil, true));

        flash(trans('documents.messages.email_sent', ['type' => trans_choice('vendor-statement::general.statement', 1)]))->success();

        return redirect()->back();
    }
}
