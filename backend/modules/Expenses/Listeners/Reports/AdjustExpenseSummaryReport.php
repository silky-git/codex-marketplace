<?php

namespace Modules\Expenses\Listeners\Reports;

use App\Events\Report\DataLoaded as Event;
use App\Reports\ExpenseSummary;
use Modules\Expenses\Models\ExpenseClaim;

class AdjustExpenseSummaryReport
{
    public function handle(Event $event)
    {
        $report = $event->class;

        if (!$report instanceof ExpenseSummary) {
            return;
        }

        if ($report->getSetting('basis') == 'cash') {
            return;
        }

        if ($report->getSetting('group') != 'category') {
            return;
        }

        $expense_claims = $report->applyFilters(ExpenseClaim::accrued(), ['date_field' => 'issued_at'])->get();

        $report->setTotals($expense_claims, 'issued_at');
    }
}
