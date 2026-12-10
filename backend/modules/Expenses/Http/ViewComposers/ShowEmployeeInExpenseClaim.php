<?php

namespace Modules\Expenses\Http\ViewComposers;

use Illuminate\View\View;

class ShowEmployeeInExpenseClaim
{
    public function compose(View $view)
    {
        $expense_claim = $view->getData()['expense_claim'];

        if (!$employee = $expense_claim->employee()) {
            return;
        }

        $view->getFactory()
            ->startPush(
                'due_at_input_end',
                view('expenses::partials.expense_claim.show_employee', compact('employee'))
            );
    }
}
