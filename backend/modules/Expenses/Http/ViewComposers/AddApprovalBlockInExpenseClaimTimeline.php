<?php

namespace Modules\Expenses\Http\ViewComposers;

use Illuminate\View\View;
use Modules\Expenses\View\Components\ExpenseClaimsShowApproval;

class AddApprovalBlockInExpenseClaimTimeline
{
    public function compose(View $view)
    {
        $expense_claim = $view->getData()['expense_claim'];

        $component = new ExpenseClaimsShowApproval($expense_claim);

        $key = $component->data();

        $content = $component->render()->with($key);

        $section = 'create_end';

        $view->getFactory()
            ->startPush(
                $section,
                $content
            );
    }
}
