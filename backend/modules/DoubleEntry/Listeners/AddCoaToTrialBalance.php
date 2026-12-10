<?php

namespace Modules\DoubleEntry\Listeners;

use App\Abstracts\Listeners\Report as Listener;
use App\Events\Report\FilterApplying;
use App\Events\Report\FilterShowing;
use App\Events\Report\RowsShowing;
use App\Traits\SearchString;
use App\Utilities\Date;
use Illuminate\Support\Str;
use Modules\DoubleEntry\Models\Account;
use Modules\DoubleEntry\Traits\Accounts;

class AddCoaToTrialBalance extends Listener
{
    use Accounts, SearchString;

    public $classes = [
        'Modules\DoubleEntry\Reports\TrialBalance',
    ];

    /**
     * Handle filter showing event.
     *
     * @param  $event
     * @return void
     */
    public function handleFilterShowing(FilterShowing $event)
    {
        if ($this->skipThisClass($event)) {
            return;
        }

        $accounts = Account::has('ledgers')
            ->isNotSubAccount()
            ->pluck('name', 'id')
            ->transform(function ($name) {
                return trans($name);
            })
            ->sort()
            ->all();

        $event->class->filters['de_accounts'] = $accounts;
        $event->class->filters['names']['de_accounts'] = trans_choice('double-entry::general.chart_of_accounts', 1);

        $event->class->filters['report_at'] = '';
        $event->class->filters['keys']['report_at'] = 'report_at';
        $event->class->filters['names']['report_at'] = trans_choice('general.reports', 1) . ' ' . trans('general.date');
        $event->class->filters['types']['report_at'] = 'date';

        $event->class->filters['basis'] = $this->getBasis();
        $event->class->filters['keys']['basis'] = 'basis';
        $event->class->filters['names']['basis'] = trans('general.basis');
        $event->class->filters['defaults']['basis'] = $event->class->getSetting('basis', 'accrual');

        $report_at = $this->getSearchStringValue('report_at');

        if (is_string($report_at) && $report_at != "") {
            $start_date = $report_at ?? null;
            $end_date = $report_at ?? null;
        } else {
            $start_date = $report_at[0] ?? null;
            $end_date = $report_at[1] ?? null;
        }

        $event->class->report_start_date = $start_date;
        $event->class->report_end_date = $end_date;

        $event->class->display_report_date_in_print = true;
    }

    /**
     * Handle filter applying event.
     *
     * @param  $event
     * @return void
     */
    public function handleFilterApplying(FilterApplying $event)
    {
        if ($this->skipThisClass($event)) {
            return;
        }

        $de_account_id = $this->getSearchStringValue('de_account_id');

        if (!empty($de_account_id)) {
            $event->model->where('id', $de_account_id);
        }

        $event->model->has('ledgers');
    }

    /**
     * Handle records showing event.
     *
     * @param  $event
     * @return void
     */
    public function handleRowsShowing(RowsShowing $event)
    {
        if ($this->skipThisClass($event)) {
            return;
        }

        $accounts = Account::with(['declass', 'sub_accounts'])
            ->get(['id', 'account_id', 'type_id', 'name'])
            ->transform(function ($account) {
                $account->name = trans($account->name);

                $class_name = trans($account->declass->name);
                $account->class_name = Str::lower($class_name);

                return $account;
            })
            ->all();

        $this->setRowNamesAndValues($event, $accounts);

        $nodes = $this->getAccountsNodes($accounts);

        $this->setTreeNodes($event, $nodes);
    }

    public function setRowNamesAndValues($event, $accounts)
    {
        foreach ($event->class->tables as $table_key => $table_name) {
            foreach ($accounts as $account) {
                if ($account->class_name != $table_key) {
                    continue;
                }

                $event->class->row_names[$table_key][$account->id] = $account->name;

                $event->class->row_values[$table_key][$account->id]['opening_debit'] = 0;
                $event->class->row_values[$table_key][$account->id]['opening_credit'] = 0;

                $event->class->row_values[$table_key][$account->id]['transaction_debit'] = 0;
                $event->class->row_values[$table_key][$account->id]['transaction_credit'] = 0;

                $event->class->row_values[$table_key][$account->id]['closing_debit'] = 0;
                $event->class->row_values[$table_key][$account->id]['closing_credit'] = 0;

                $event->class->row_index[$table_key][$account->id] = 0;
            }
        }
    }

    public function setTreeNodes($event, $nodes)
    {
        foreach ($event->class->tables as $table_key => $table_name) {
            foreach ($nodes as $id => $node) {
                if (!isset($event->class->row_names[$table_key][$id])) {
                    continue;
                }

                $event->class->row_tree_nodes[$table_key][$id] = $node;
            }
        }
    }
}
