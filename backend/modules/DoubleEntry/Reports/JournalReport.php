<?php

namespace Modules\DoubleEntry\Reports;

use App\Abstracts\Report;
use Modules\DoubleEntry\Models\Ledger;

class JournalReport extends Report
{
    public $default_name = 'double-entry::general.journal_report';

    public $category = 'general.accounting';

    public $icon = 'balance';

    public function getGrandTotal()
    {
        return trans('general.na');
    }

    public function setViews()
    {
        parent::setViews();

        $this->views['header'] = 'double-entry::journal_report.header';
        $this->views['detail'] = 'double-entry::journal_report.detail';
        $this->views['detail.content.header'] = 'double-entry::journal_report.content.header';
        $this->views['detail.table.header'] = 'double-entry::journal_report.table.header';
        $this->views['detail.table.body'] = 'double-entry::journal_report.table.body';
        $this->views['detail.table.row'] = 'double-entry::journal_report.table.row';
        $this->views['detail.table.footer'] = 'double-entry::journal_report.table.footer';
    }

    public function setData()
    {
        $report_at = $this->getSearchStringValue('report_at');
        $basis = $this->getSearchStringValue('basis', 'accrual');
        $contact = $this->getSearchStringValue('contact', '');
        $de_account_id = $this->getSearchStringValue('de_account_id');

        $args = [
            'report_at' => $report_at,
            'basis' => $basis,
            'contact' => $contact,
            'de_account_id' => $de_account_id,
        ];

        $builder = $this->applyFilters(Ledger::with(['ledgerable', 'account']), $args);

        $this->reference_documents = $this->transformData($builder);

        // dd($this->reference_documents);

        //  ignore the 
    }

    public function getFields()
    {
        return [];
    }

    private function transformData($builder)
    {
        $entries = $builder->get()->sortBy('ledgerable.issues_at', SORT_REGULAR, 3)->asEntries();

        if ($entries->count() === 0) {
            return collect();
        }

        $reference_documents = collect();

        foreach ($entries as $key => $entry) {
            $reference_documents->push($this->transformLedgersDocuments($entry));
        }

        $reference_documents = $reference_documents->sortBy('issued_at', SORT_REGULAR, 3);



        return $reference_documents;
    }

    private function transformLedgersDocuments($ledger_items)
    {
        // Filter out items where entry_type is 'discount'
        $filtered_items = $ledger_items->filter(function ($item) {
            return $item->entry_type !== 'discount';
        });
    
        return (object) [
            'date' => company_date($filtered_items->first()->issued_at),
            'issued_at' => strtotime($filtered_items->first()->issued_at),
            'link' => $filtered_items->first()->ledgerable_link,
            'transaction' => $filtered_items->first()->transaction,
            'debit_total' => money($filtered_items->sum('debit'), setting('default.currency'), true),
            'credit_total' => money($filtered_items->sum('credit'), setting('default.currency'), true),
            'ledgers' => $filtered_items,
        ];
    }
    
}
