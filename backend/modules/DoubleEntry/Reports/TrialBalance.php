<?php

namespace Modules\DoubleEntry\Reports;

use App\Abstracts\Report;
use App\Utilities\Date;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\DoubleEntry\Models\Account;
use Modules\DoubleEntry\Models\DEClass;

class TrialBalance extends Report
{
    public $default_name = 'double-entry::general.trial_balance';

    public $category = 'general.accounting';

    public $icon = 'balance';

    public $type = 'detail';

    public $column_name_width = 'w-1/12';

    public $column_value_width = 'w-1/12';

    public $start_date = "";

    public $end_date = "";

    public $content_footer_total = [
        'opening_debit' => 0, 'opening_credit' => 0,
        'transaction_debit' => 0, 'transaction_credit' => 0,
        'closing_debit' => 0, 'closing_credit' => 0
    ];

    public $current_financial_year = "";

    public $no_records = false;

    public function getGrandTotal()
    {
        if (!$this->loaded) {
            $this->load();
        }

        $total = (float) $this->footer_totals['closing_debit'] - (float) $this->footer_totals['closing_credit'];

        $total = money($total, setting('default.currency'), true)->format();

        return $total;
    }

    public function setViews()
    {
        parent::setViews();

        $this->views['detail'] = 'double-entry::trial_balance.detail';
        $this->views['detail.content.header'] = 'double-entry::trial_balance.content.header';
        $this->views['detail.content.footer'] = 'double-entry::trial_balance.content.footer';
        $this->views['detail.table.header'] = 'double-entry::trial_balance.table.header';
        $this->views['detail.table.body'] = 'double-entry::trial_balance.table.body';
        $this->views['detail.table.row'] = 'double-entry::trial_balance.table.row';
        $this->views['detail.table.footer'] = 'double-entry::trial_balance.table.footer';
    }

    public function setTables()
    {
        $this->tables = DEClass::has('accounts.ledgers')
            ->get(['name'])
            ->mapWithKeys(function ($class) {
                $class->name = trans($class->name);

                return [Str::lower($class->name) => $class->name];
            })
            ->all();
    }

    public function setDates()
    {
        foreach ($this->tables as $table_key => $table_name) {
            $this->footer_totals[$table_key]['closing_debit'] = 0;
            $this->footer_totals[$table_key]['closing_credit'] = 0;
            $this->footer_totals[$table_key]['opening_debit'] = 0;
            $this->footer_totals[$table_key]['opening_credit'] = 0;
            $this->footer_totals[$table_key]['transaction_debit'] = 0;
            $this->footer_totals[$table_key]['transaction_credit'] = 0;
        }
    }

    public function setData()
    {
        $query = $this->applyFilters(Account::query());

        $accounts = $query->get();

        if ($accounts->isEmpty()) {
            $this->no_records = true;

            return;
        }
        $rowIndex = 1; //use this index to set different color for every Row
        $accounts = $this->setDateInterval($accounts);
        foreach ($this->tables as $table_key => $table_name) {
            foreach ($this->row_values[$table_key] as $id => $value) {
                $account = $accounts->where('id', $id)->first();

                if (is_null($account)) {
                    continue;
                }

                $closingBalance = $account->balance_without_subaccounts;
                $transactionDebit = $account->debitTotalCurrentFinancialYear;
                $transactionCredit = $account->creditTotalCurrentFinancialYear;
                $openingBalance = $account->opening_balance;
                if ($openingBalance < 0) {
                    $this->row_values[$table_key][$id]['opening_debit'] = 0;
                    $this->row_values[$table_key][$id]['opening_credit'] = abs($openingBalance);
                    $this->footer_totals[$table_key]['opening_credit'] += abs($openingBalance);
                }

                if ($openingBalance > 0) {
                    $this->row_values[$table_key][$id]['opening_debit'] = abs($openingBalance);
                    $this->row_values[$table_key][$id]['opening_credit'] = 0;
                    $this->footer_totals[$table_key]['opening_debit'] += abs($openingBalance);
                }

                if ($closingBalance < 0) {
                    $this->row_values[$table_key][$id]['closing_debit'] = 0;
                    $this->row_values[$table_key][$id]['closing_credit'] = abs($closingBalance);
                    $this->footer_totals[$table_key]['closing_credit'] += abs($closingBalance);
                }

                if ($closingBalance > 0) {
                    $this->row_values[$table_key][$id]['closing_debit'] = abs($closingBalance);
                    $this->row_values[$table_key][$id]['closing_credit'] = 0;
                    $this->footer_totals[$table_key]['closing_debit'] += abs($closingBalance);
                }

                $this->row_values[$table_key][$id]['transaction_debit'] = abs($transactionDebit);
                $this->footer_totals[$table_key]['transaction_debit'] += abs($transactionDebit);
                $this->row_values[$table_key][$id]['transaction_credit'] = abs($transactionCredit);
                $this->footer_totals[$table_key]['transaction_credit'] += abs($transactionCredit);

                $this->row_names[$table_key][$id] = $account->name_linked_general_ledger;
                $this->row_index[$table_key][$id] = $rowIndex;
                $rowIndex++;
            }
            $this->content_footer_total['closing_debit'] += $this->footer_totals[$table_key]['closing_debit'];
            $this->content_footer_total['closing_credit'] += $this->footer_totals[$table_key]['closing_credit'];
            $this->content_footer_total['opening_debit'] += $this->footer_totals[$table_key]['opening_debit'];
            $this->content_footer_total['opening_credit'] += $this->footer_totals[$table_key]['opening_credit'];
            $this->content_footer_total['transaction_debit'] += $this->footer_totals[$table_key]['transaction_debit'];
            $this->content_footer_total['transaction_credit'] += $this->footer_totals[$table_key]['transaction_credit'];
        }
    }

    public function getFields()
    {
        return [];
    }

    public function setDateInterval($accounts)
    {
        $report_at = $this->getSearchStringValue('report_at');
        $transactionsStartDate = null;
        $transactionsEndDate = null;

        if (is_array($report_at)) {
            $transactionsStartDate =  Carbon::parse($report_at[0])->format('Y-m-d');
            $transactionsEndDate =  Carbon::parse($report_at[1])->format('Y-m-d');
            $report_at = $report_at[1];
        } elseif (!isset($report_at) || $report_at == "") {
            $report_at =   Date::today()->toDateString();
        } else {
            $transactionsStartDate = Carbon::parse($report_at)->format('Y-m-d');
            $transactionsEndDate = Carbon::parse($report_at)->format('Y-m-d');
        }

        $end_date = Date::createFromFormat('Y-m-d', $report_at);

        $start_date = Date::createFromTimestamp(0)->startOfDay();

        $accounts->map(function ($account) use ($start_date, $end_date, $transactionsStartDate, $transactionsEndDate) {
            $account->start_date = $start_date;
            $account->end_date = $end_date;
            $account->transactions_start_date = $transactionsStartDate;
            $account->transactions_end_date = $transactionsEndDate;

            return $account;
        });

        return $accounts;
    }
}
