<?php

namespace Modules\Expenses\Http\Controllers\Modals;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Expenses\Jobs\RefuseExpenseClaim;
use Modules\Expenses\Models\ExpenseClaim as Document;

class ExpenseClaimRefusals extends Controller
{
    public function __construct()
    {
        //
    }

    public function create(Document $document): JsonResponse
    {
        $html = view('expenses::modals.documents.refusal', compact('document'))->render();

        return response()->json([
            'success' => true,
            'error'   => false,
            'message' => null,
            'html'    => $html,
            'data'    => [
                'title'         => trans('expenses::expense_claims.refuse') . ' ' . trans_choice('expenses::general.expense_claims', 1),
                'buttons' => [
                    'cancel' => [
                        'text' => trans('general.cancel'),
                        'class' => 'btn-outline-secondary'
                    ],
                    'confirm' => [
                        'text' => trans('general.save'),
                        'class' => 'btn-success'
                    ]
                ],
            ]
        ]);
    }

    public function store(Document $document, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new RefuseExpenseClaim($document, $request->get('reason')));

        if ($response['success']) {
            $response['redirect'] = route('expenses.expense-claims.show', $document->id);

            $message = trans('expenses::expense_claims.messages.refused');

            flash($message)->success();
        } else {
            $response['redirect'] = null;
        }

        return response()->json($response);
    }
}
