<?php

namespace App\Http\Controllers\Api\Reports;


use Illuminate\Http\Request;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Common\Api\PosReportsRequest;
use App\Models\Document\Document;
use Carbon\Carbon;

class ReportsController extends ApiController
{

    public function __construct()
    {
        $this->middleware('permission:read-pos-api-reports')->only('index');
    }


    public function index(PosReportsRequest $request)
    {
        $data = Document::whereIn('type', ['credit-note', 'pos-order'])
            ->whereIn('status', ['processed','paid','partial'])
            ->when($request->start_date, function ($q) use ($request) {
                return $q->whereDate('issued_at', '>=', $request->start_date);
            })->when($request->end_date, function ($q) use ($request) {
                return $q->whereDate('issued_at', '<=', $request->end_date);
            });

        if ((!user()->hasRole('admin') || !user()->hasRole('manager') || !user()->hasRole('accountant'))) {
            $data = $data->where('created_by', auth()->user()->id);
        }

        $data = $data->get();

        return $this->respond([
            'total_sales'                        =>         round($this->calculteTotalSales($data), 2) ?? 0,
            'net_sales'                          =>         round($this->calculteNetSales($data), 2)   ?? 0,
            'cash_payment'                       =>         round($this->calculteCashTotal($data), 2) ?? 0,
            'electroinc_payment'                 =>         round($this->calculteElcTotal($data), 2) ?? 0,
            'total_refund'                       =>         round($this->calculteRetuenTotal($data), 2) ?? 0,

        ], 'data retrived successfully');
    }




    public function calculteTotalSales($data)
    {
        $totalsales = 0;
        foreach ($data as $single) {
            $totalsales += $single->totals()->code('total')->sum('amount');
        };
        return $totalsales;
    }


    public function calculteNetSales($data)
    {
        $netTotal = 0;
        foreach ($data as $single) {
            $netTotal += $single->totals()->code('sub_total')->sum('amount');
        };
        return $netTotal;
    }

    public function calculteCashTotal($data)
    {
        $cacheTotal = 0;
        foreach ($data as $single) {
            $cacheTotal += $single->transactions()->isdocument()->paytype(setting('pos.general.cash_payment_method'))->sum('amount');
        };
        return $cacheTotal;
    }

    public function calculteElcTotal($data)
    {
        $elcTotal = 0;
        foreach ($data as $single) {
            $elcTotal += $single->transactions()->isdocument()->paytype(setting('pos.general.card_payment_method'))->sum('amount');
        };
        return $elcTotal;
    }

    public function calculteRetuenTotal($data)
    {
        $returnTotal = 0;
        foreach ($data as $single) {
            $returnTotal += $single->transactions()->isdocument()->type('credit_note_refund')->sum('amount'); // credit_note_refund
            // $returnTotal += $single->transactions()->isdocument()->type('debit_note_refund')->sum('amount');
        };
        return $returnTotal;
    }
}
