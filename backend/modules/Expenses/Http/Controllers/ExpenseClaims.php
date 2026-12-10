<?php

namespace Modules\Expenses\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Events\Document\DocumentCancelled;
use App\Events\Document\DocumentPrinting;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Jobs\Document\UpdateDocument;
use App\Traits\Documents;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Events\ExpenseClaimApproved;
use Modules\Expenses\Events\ExpenseClaimPending;
use Modules\Expenses\Http\Requests\ExpenseClaim as Request;
use Modules\Expenses\Models\ExpenseClaim as Document;

class ExpenseClaims extends Controller
{
    use Documents;

    public function __construct()
    {
        parent::__construct();

        $this->middleware('expenses.claimed_by_employee')
            ->only('show', 'edit', 'update', 'destroy', 'markPending', 'markApproved', 'markCancelled', 'markPaid', 'duplicate', 'pdfExpenseClaim', 'printExpenseClaim');
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->query->get('search');

        request()->query->replace([
            'search' => str_replace('employee.id', 'employee.employee_id', $search),
        ]);

        $expense_claims = Document::select('documents.*')
            ->with('contact', 'transactions', 'details.employee.contact')
            ->when($this->getEmployee(), function ($query, $employee) {
                return $query->leftJoin('expenses_expense_claim_details', 'documents.id', '=', 'expenses_expense_claim_details.document_id')
                    ->where('expenses_expense_claim_details.employee_id', $employee->id);
            }, function ($query) {
                return $query->leftJoin('expenses_expense_claim_details', 'documents.id', '=', 'expenses_expense_claim_details.document_id')
                    ->where('expenses_expense_claim_details.approver_id', user()->id)
                    ->orWhereNull('expenses_expense_claim_details.approver_id');
            })
            ->collect(['document_number' => 'desc']);

        request()->query->replace([
            'search' => $search,
        ]);

        return $this->response('expenses::expense_claims.index', compact('expense_claims'));
    }

    public function create()
    {
        return view('expenses::expense_claims.create');
    }

    public function store(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateDocument($request));

        if ($response['success']) {
            $response['redirect'] = route('expenses.expense-claims.show', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('expenses.expense-claims.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function show(Document $expense_claim)
    {
        // Get Expense Claim Totals
        foreach ($expense_claim->totals_sorted as $expense_claim_total) {
            $expense_claim->{$expense_claim_total->code} = $expense_claim_total->amount;
        }

        $currency_code = $expense_claim->currency_code;

        $total = money($expense_claim->total, $currency_code, true)->format();
        $expense_claim->grand_total = money($total, $currency_code)->getAmount();

        return $this->response('expenses::expense_claims.show', compact('expense_claim'));
    }

    public function edit(Document $expense_claim)
    {
        return view('expenses::expense_claims.edit', compact('expense_claim'));
    }

    public function update(Document $expense_claim, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateDocument($expense_claim, $request));

        if ($response['success']) {
            $response['redirect'] = route('expenses.expense-claims.show', $response['data']->id);

            $message = trans('messages.success.updated', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('expenses.expense-claims.edit', $expense_claim->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy(Document $expense_claim): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteDocument($expense_claim));

        $response['redirect'] = route('expenses.expense-claims.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function markPending(Document $expense_claim): RedirectResponse
    {
        event(new ExpenseClaimPending($expense_claim));

        $message = trans('expenses::expense_claims.messages.marked_pending', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    public function markApproved(Document $expense_claim): RedirectResponse
    {
        event(new ExpenseClaimApproved($expense_claim));

        $message = trans('expenses::expense_claims.messages.marked_approved', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    public function markCancelled(Document $expense_claim): RedirectResponse
    {
        event(new DocumentCancelled($expense_claim));

        $message = trans('expenses::expense_claims.messages.marked_cancelled', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

        flash($message)->success();

        return redirect()->back();
    }

    public function markPaid(Document $expense_claim): RedirectResponse
    {
        try {
            $this->dispatch(new CreateBankingDocumentTransaction($expense_claim, [
                'type'       => 'expense',
                'contact_id' => $expense_claim->reimburse ? $expense_claim->employee()->contact_id : $expense_claim->contact_id,
            ]));

            $message = trans('documents.messages.marked_paid', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

            flash($message)->success();
        } catch (\Exception $e) {
            $message = $e->getMessage();

            flash($message)->error()->important();
        }

        return redirect()->back();
    }

    public function duplicate(Document $expense_claim): RedirectResponse
    {
        $clone = $this->dispatch(new DuplicateDocument($expense_claim));

        $message = trans('messages.success.duplicated', ['type' => trans_choice('expenses::general.expense_claims', 1)]);

        flash($message)->success();

        return redirect()->route('expenses.expense-claims.edit', $clone->id);
    }

    public function pdfExpenseClaim(Document $expense_claim): Response
    {
        event(new DocumentPrinting($expense_claim));

        $currency_style = true;

        $html = view($expense_claim->template_path, compact('expense_claim', 'currency_style'))->render();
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

        $file_name = $this->getDocumentFileName($expense_claim);

        return $pdf->download($file_name);
    }

    public function printExpenseClaim(Document $expense_claim): string
    {
        event(new DocumentPrinting($expense_claim));

        $view = view($expense_claim->template_path, compact('expense_claim'));

        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    private function getEmployee(): ?Employee
    {
        $employee = null;

        // TODO: don't use the "admin" role, but introduce some permission instead
        if (user()->hasRole('employee') && !user()->hasRole('admin')) {
            $employee = Employee::where('contact_id', user()->contact->id)->first();
        }

        return $employee;
    }
}
