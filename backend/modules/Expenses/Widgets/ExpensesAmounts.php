<?php

namespace Modules\Expenses\Widgets;

use Akaunting\Apexcharts\Charts;
use App\Abstracts\Widget;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use Illuminate\Database\Eloquent\Builder;
use Modules\Expenses\Models\ExpenseClaim;

class ExpensesAmounts extends Widget
{
    public $default_name = 'expenses::widgets.expenses_amounts';

    public function show()
    {
        $total_amount = $payments_amount_to_be_paid = $payments_amount_received = 0;

        $contact = Contact::with('employee')
            ->where('user_id', user_id())
            ->first();

        if ($contact && $contact->employee) {
            $model = ExpenseClaim::whereHas('details', function (Builder $query) use ($contact) {
                $query->where('employee_id', $contact->employee->id);
            });

            $expense_claims = $this->applyFilters($model, ['date_field' => 'issued_at'])->get();

            $total_amount = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->where('status', '<>', 'draft')->sum('amount');
            });

            $claim_ids = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->whereIn('status', ['paid', 'partial'])->pluck('id');
            });

            $payments_amount_received = Transaction::whereIn('document_id', $claim_ids)
                ->sum('amount');

            $payments_amount_to_be_paid = $total_amount - $payments_amount_received;
        }

        $labels = [
            'approved' => $total_amount . ' - ' . trans_choice('general.totals', 1),
            'opened' => $payments_amount_to_be_paid . ' - ' . trans('general.unpaid'),
            'paid' => $payments_amount_received . ' - ' . trans('general.paid'),
        ];

        $values = [
            $total_amount,
            $payments_amount_to_be_paid,
            $payments_amount_received,
        ];

        $chart = new Charts();

        $chart->setType('donut')
            ->setWidth('100%')
            ->setHeight(300)
            ->setLabels(array_values($labels))
            ->setDataset(trans_choice('expenses::general.expense_claims', 2), 'donut', array_values($values));

        return $this->view('widgets.donut_chart', [
            'chart' => $chart,
        ]);
    }
}
