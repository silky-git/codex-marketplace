<?php

namespace App\Http\Controllers\Portal;

use ArPHP\I18N\Arabic;
use App\Utilities\Modules;
use App\Traits\Transactions;
use App\Models\Setting\Currency;
use App\Abstracts\Http\Controller;
use App\Models\Banking\Transaction;
use Illuminate\Support\Facades\URL;
use App\Events\Banking\TransactionPrinting;
use App\Http\Requests\Portal\PaymentShow as Request;

class Payments extends Controller
{
    use Transactions;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request()->get('search');

        $payments = Transaction::income()->where('contact_id', '=', user()->contact->id)->usingSearchString($search)->sortable('paid_at')->paginate();

        $payment_methods = Modules::getPaymentMethods('all');

        return $this->response('portal.payments.index', compact('payments', 'payment_methods'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Transaction  $payment
     *
     * @return Response
     */
    public function show(Transaction $payment, Request $request)
    {
        $payment_methods = Modules::getPaymentMethods('all');

        return view('portal.payments.show', compact('payment', 'payment_methods'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function currencies()
    {
        $currencies = Currency::collect();

        return $this->response('portal.currencies.index', compact('currencies'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Transaction $payment
     *
     * @return Response
     */
    public function printPayment(Transaction $payment, Request $request)
    {
        event(new TransactionPrinting($payment));

        $transaction = $payment;
        $view = view('banking.transactions.print_default', compact('transaction'));

        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Transaction $payment
     *
     * @return Response
     */
    public function pdfPayment(Transaction $payment, Request $request)
    {
        event(new TransactionPrinting($payment));

        $currency_style = true;

        $transaction = $payment;
        $html = view('banking.transactions.print_default', compact('transaction', 'currency_style'));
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

        $file_name = $this->getTransactionFileName($payment);

        return $pdf->download($file_name);
    }

    public function preview(Transaction $payment)
    {
        if (empty($payment)) {
            return redirect()->route('login');
        }

        return view('portal.payments.preview', compact('payment'));
    }

    public function signed(Transaction $payment)
    {
        if (empty($payment)) {
            return redirect()->route('login');
        }

        $payment_methods = Modules::getPaymentMethods();

        $print_action = URL::signedRoute('signed.payments.print', [$payment->id]);
        $pdf_action = URL::signedRoute('signed.payments.pdf', [$payment->id]);

        return view('portal.payments.signed', compact('payment', 'payment_methods', 'print_action', 'pdf_action'));
    }
}
