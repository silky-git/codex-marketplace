<?php

namespace Modules\Expenses\Http\ViewComposers;

use Illuminate\View\View;
use Modules\Expenses\Models\ExpenseClaim;

class AddEmployeeColumnInExpenseClaimList
{
    public function compose(View $view)
    {
        if ($view->name() === 'expenses::expense_claims.index') {
            $this->showHeader($view);
        }

        if ($view->name() === 'partials.documents.index.card-table-row') {
            $this->showCell($view);
        }
    }

    private function showHeader(View $view): void
    {
        $view->getFactory()
            ->startPush(
                'contact_name_th_end',
                view('expenses::partials.expense_claims.employee_column_header')
            );
    }

    private function showCell(View $view): void
    {
        if ($view->getData()['type'] !== ExpenseClaim::TYPE) {
            return;
        }

        $item = $view->getData()['item'];

        $view_factory = $view->getFactory();

        $view_factory->flushStack('contact_name_td_end');

        $view_factory->startPush(
            'contact_name_td_end',
            view('expenses::partials.expense_claims.employee_column_cell', compact('item'))
        );
    }
}
