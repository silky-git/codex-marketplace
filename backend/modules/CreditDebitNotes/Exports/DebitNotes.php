<?php

namespace Modules\CreditDebitNotes\Exports;

use Modules\CreditDebitNotes\Exports\Sheets\DebitNote as Base;
use Modules\CreditDebitNotes\Exports\Sheets\DebitItems;
use Modules\CreditDebitNotes\Exports\Sheets\DebitItemTaxes;
use Modules\CreditDebitNotes\Exports\Sheets\DebitHistories;
use Modules\CreditDebitNotes\Exports\Sheets\DebitTotals;
use Modules\CreditDebitNotes\Exports\Sheets\DebitTransactions;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DebitNotes implements WithMultipleSheets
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
            new DebitItems($this->ids),
            new DebitItemTaxes($this->ids),
            new DebitHistories($this->ids),
            new DebitTotals($this->ids),
            new DebitTransactions($this->ids),
        ];
    }
}
