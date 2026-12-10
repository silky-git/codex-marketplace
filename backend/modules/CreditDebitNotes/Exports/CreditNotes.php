<?php

namespace Modules\CreditDebitNotes\Exports;

use Modules\CreditDebitNotes\Exports\Sheets\CreditNote as Base;
use Modules\CreditDebitNotes\Exports\Sheets\CreditItems;
use Modules\CreditDebitNotes\Exports\Sheets\CreditItemTaxes;
use Modules\CreditDebitNotes\Exports\Sheets\CreditHistories;
use Modules\CreditDebitNotes\Exports\Sheets\CreditTotals;
use Modules\CreditDebitNotes\Exports\Sheets\CreditTransactions;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CreditNotes implements WithMultipleSheets
{
    use Exportable;

    public $ids;

    public function __construct($ids = null)
    {
        $this->ids = $ids;
    }

    public function sheets(): array
    {
        return [
            new Base($this->ids),
            new CreditItems($this->ids),
            new CreditItemTaxes($this->ids),
            new CreditHistories($this->ids),
            new CreditTotals($this->ids),
            new CreditTransactions($this->ids),
        ];
    }
}
