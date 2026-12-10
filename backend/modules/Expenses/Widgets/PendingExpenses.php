<?php

namespace Modules\Expenses\Widgets;

use App\Abstracts\Widget;
use Modules\Expenses\Models\ExpenseClaim;

class PendingExpenses extends Widget
{
    public $default_name = 'expenses::widgets.pending_expenses';

    public $default_settings = [
        'width' => 'w-full lg:w-1/3 px-12 my-8',
    ];

    public function show()
    {
        $expense_claims = ExpenseClaim::where('status', '=', 'pending');

        $pending_expenses = $this->applyFilters($expense_claims, ['date_field' => 'issued_at'])
            ->sum('amount');

        return $this->view('expenses::widgets.pending_expenses', compact('pending_expenses'));
    }
}
