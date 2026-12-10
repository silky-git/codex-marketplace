<?php

namespace Modules\Expenses\Http\Controllers\Modals;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Banking\Transaction as Request;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Models\Banking\Account;
use App\Models\Setting\Currency;
use App\Traits\Transactions;
use App\Traits\Uploads;
use App\Utilities\Modules;
use Illuminate\Http\JsonResponse;
use Modules\Expenses\Models\ExpenseClaim as Document;

class DocumentTransactions extends Controller
{
    use Uploads, Transactions;

    public function __construct()
    {
        //
    }

    public function create(Document $document): JsonResponse
    {
        $accounts = Account::enabled()->orderBy('name')->pluck('name', 'id');

        $currencies = Currency::enabled()->orderBy('name')->pluck('name', 'code')->toArray();

        $currency = Currency::where('code', $document->currency_code)->first();

        $payment_methods = Modules::getPaymentMethods();

        $paid = $document->paid;

        $number = $this->getNextTransactionNumber();

        // Get document Totals
        foreach ($document->totals as $document_total) {
            $document->{$document_total->code} = $document_total->amount;
        }

        $total = money($document->total, $currency->code, true)->format();

        $document->grand_total = money($total, $currency->code)->getAmount();

        if (!empty($paid)) {
            $document->grand_total = round($document->total - $paid, $currency->precision);
        }

        $html = view('expenses::modals.documents.payment', compact('document', 'accounts', 'currencies', 'currency', 'payment_methods', 'number'))->render();

        return response()->json([
            'success' => true,
            'error'   => false,
            'message' => 'null',
            'html'    => $html,
            'data'    => [
                'title'   => trans('general.title.new', ['type' => trans_choice('general.payments', 1)]),
                'buttons' => [
                    'cancel'  => [
                        'text'  => trans('general.cancel'),
                        'class' => 'btn-outline-secondary'
                    ],
                    'payment' => [
                        'text'  => trans('invoices.accept_payments'),
                        'class' => 'long-texts',
                        'url'   => route('apps.categories.show', 'payment-method')
                    ],
                    'confirm' => [
                        'text'  => trans('general.save'),
                        'class' => 'btn-success'
                    ]
                ]
            ]
        ]);
    }

    public function store(Document $document, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateBankingDocumentTransaction($document, array_merge($request->all(), [
            'type'       => 'expense',
            'contact_id' => $document->reimburse ? $document->employee()->contact_id : $document->contact_id,
        ])));

        if ($response['success']) {
            $response['redirect'] = route('expenses.expense-claims.show', $document->id);

            $message = trans('messages.success.added', ['type' => trans_choice('general.payments', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = null;
        }

        return response()->json($response);
    }
}
