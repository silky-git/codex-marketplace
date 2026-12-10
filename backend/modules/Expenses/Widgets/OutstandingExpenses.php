<?php

namespace Modules\Expenses\Widgets;

use App\Abstracts\Widget;
use App\Models\Banking\Transaction;
use Modules\Expenses\Models\ExpenseClaim;

class OutstandingExpenses extends Widget
{
    public $default_name = 'expenses::widgets.outstanding_expenses';

    public $default_settings = [
        'width' => 'w-full lg:w-1/3 px-12 my-8',
    ];

    public function show()
    {
        $expense_claim_ids = ExpenseClaim::whereIn('status', ['approved', 'partial'])->pluck('id')->all();

        $documents_amount = ExpenseClaim::whereIn('id', $expense_claim_ids)->sum('amount');

        $paid_amount = Transaction::expense()->whereIn('document_id', $expense_claim_ids)->sum('amount');

        return $this->view('expenses::widgets.outstanding_expenses', [
            'outstanding_expenses' => $documents_amount - $paid_amount,
        ]);
    }
}
