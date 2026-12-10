<?php

namespace Modules\Expenses\Http\ViewComposers;

use Illuminate\View\View;
use Modules\Expenses\Models\ExpenseClaim;

class AddExpenseDateFieldInItemLine
{
    public function compose(View $view)
    {
        if ($view->getData()['type'] !== ExpenseClaim::TYPE) {
            return;
        }

        $view->getFactory()->startPush('item_custom_fields', view('expenses::partials.expense_claim.item_expense_date_field'));
    }
}
