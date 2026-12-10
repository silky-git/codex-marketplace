<?php

namespace Modules\Expenses\Http\ViewComposers\Widgets;

use App\Abstracts\Widget;
use App\Utilities\Date;
use Illuminate\View\View;
use Modules\Expenses\Models\ExpenseClaim;

class AdjustTotalProfitWidget extends Widget
{
    public function compose(View $view)
    {
        $totals = $view->getData()['totals'];
        $open = $overdue = 0;

        $this->applyFilters(
            ExpenseClaim::with('transactions')->accrued()->notPaid(),
            ['date_field' => 'created_at']
        )->each(
            function ($expense_claim) use (&$open, &$overdue) {
                list($open_tmp, $overdue_tmp) = $this->calculateDocumentTotals($expense_claim);

                $open += $open_tmp;
                $overdue += $overdue_tmp;
            }
        );

        $totals['grand'] = $totals['grand']->subtract(money($open + $overdue, setting('default.currency'), true));
        $totals['open'] = $totals['open']->subtract(money($open, setting('default.currency'), true));
        $totals['overdue'] = $totals['overdue']->subtract(money($overdue, setting('default.currency'), true));

        $view->with(['totals' => $totals]);
    }
}
