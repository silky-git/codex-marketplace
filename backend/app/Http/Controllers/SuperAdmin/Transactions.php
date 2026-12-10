<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Banking\Transaction;
use App\Scopes\Company;
use App\Abstracts\Http\Controller;

class Transactions extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function index()
    {
        $transactions = Transaction::withoutGlobalScope(Company::class)->orderBy("created_at","DESC")->whereNotNull('mada_callback')->collect();
        $cashTotal = Transaction::withoutGlobalScope(Company::class)->whereNotNull('mada_callback')->paytype('offline-payments.cash.1')->sum('amount');
        $madaTotal = Transaction::withoutGlobalScope(Company::class)->whereNotNull('mada_callback')->paytype('offline-payments.bank_card.pos')->sum('amount');
        
        $cardOffileTotal = Transaction::withoutGlobalScope(Company::class)->whereNull('mada_callback')->paytype('offline-payments.bank_card.pos')->sum('amount');
        $cashOffileTotal = Transaction::withoutGlobalScope(Company::class)->whereNull('mada_callback')->paytype('offline-payments.cash.1')->sum('amount');

        return view('super-admin.report.transactions.index', compact('transactions', 'cashTotal', 'madaTotal', 'cardOffileTotal', 'cashOffileTotal'));
    }

}
