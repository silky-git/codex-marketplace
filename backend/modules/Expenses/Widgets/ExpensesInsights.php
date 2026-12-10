<?php

namespace Modules\Expenses\Widgets;

use Akaunting\Apexcharts\Chart as Charts;
use App\Abstracts\Widget;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use Illuminate\Database\Eloquent\Builder;
use Modules\Expenses\Models\ExpenseClaim;

class ExpensesInsights extends Widget
{
    public $default_name = 'expenses::widgets.expenses_insights';

    public function show()
    {
        $payments_number = $total_paid = $total_approved = $total_opened = 0;

        $contact = Contact::with('employee')
            ->where('user_id', user_id())
            ->first();

        if ($contact && $contact->employee) {
            $model = ExpenseClaim::whereHas('details', function (Builder $query) use ($contact) {
                $query->where('employee_id', $contact->employee->id);
            });

            $expense_claims = $this->applyFilters($model, ['date_field' => 'issued_at'])->get();

            $total_approved = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->whereIn('status', ['approved', 'partial'])->count();
            });

            $total_opened = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->whereIn('status', ['pending', 'refused'])->count();
            });

            $total_paid = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->where('status', 'paid')->count();
            });

            $claim_ids = $expense_claims->pipe(function ($expense_claims) {
                return $expense_claims->whereIn('status', ['paid', 'partial'])->pluck('id');
            });

            $payments_number = Transaction::whereIn('document_id', $claim_ids)
                ->count();
        }

        $labels = [
            'approved' => $total_approved . ' - ' . trans('documents.statuses.approved'),
            'opened' => $total_opened . ' - ' . trans('documents.statuses.open'),
            'paid' => $total_paid . ' - ' . trans('documents.statuses.paid'),
            'received' => $payments_number . ' - ' . trans('documents.statuses.received'),
        ];

        $values = [
            $total_approved,
            $total_opened,
            $total_paid,
            $payments_number,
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
