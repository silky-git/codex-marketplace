<?php

namespace Modules\Expenses\Http\ViewComposers;

use Illuminate\View\View;

class AddPaidByFieldInExpenseClaim
{
    public function compose(View $view)
    {
        $reimburse = true;

        if (isset($view->getData()['expense_claim'])){
            $reimburse = $view->getData()['expense_claim']->reimburse;
        }

        $view->getFactory()
            ->startPush(
                'due_at_input_end',
                view('expenses::partials.expense_claim.paid_by', compact('reimburse'))
            );
    }
}
