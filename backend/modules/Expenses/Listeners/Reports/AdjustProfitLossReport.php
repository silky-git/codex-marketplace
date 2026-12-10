<?php

namespace Modules\Expenses\Listeners\Reports;

use App\Events\Report\DataLoaded as Event;
use App\Reports\ProfitLoss;
use Modules\Expenses\Models\ExpenseClaim;

class AdjustProfitLossReport
{
    public function handle(Event $event)
    {
        $report = $event->class;

        if (!$report instanceof ProfitLoss) {
            return;
        }

        if ($report->getSetting('basis') == 'cash') {
            return;
        }

        if ($report->getSetting('group') != 'category') {
            return;
        }

        $expense_claims = $report->applyFilters(ExpenseClaim::with('totals')->accrued(), ['date_field' => 'issued_at'])->get();

        $report->setTotals($expense_claims, 'issued_at', true, $report->tables['expense'], false);
    }
}
