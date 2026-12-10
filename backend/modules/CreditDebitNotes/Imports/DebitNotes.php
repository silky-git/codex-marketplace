<?php

namespace Modules\CreditDebitNotes\Imports;

use App\Abstracts\ImportMultipleSheets;
use Modules\CreditDebitNotes\Imports\Sheets\DebitNote as Base;
use Modules\CreditDebitNotes\Imports\Sheets\DebitItems;
use Modules\CreditDebitNotes\Imports\Sheets\DebitItemTaxes;
use Modules\CreditDebitNotes\Imports\Sheets\DebitHistories;
use Modules\CreditDebitNotes\Imports\Sheets\DebitTotals;
use Modules\CreditDebitNotes\Imports\Sheets\DebitTransactions;
use Modules\CreditDebitNotes\Models\DebitNote;

class DebitNotes extends ImportMultipleSheets
{
    protected $type = DebitNote::TYPE;

    public function sheets(): array
    {
        return [
            'debit_note' => new Base(),
            'debit_items' => new DebitItems( $this->type ),
            'debit_item_taxes' => new DebitItemTaxes( $this->type ),
            'debit_histories' => new DebitHistories( $this->type ),
            'debit_totals' => new DebitTotals( $this->type ),
            'debit_transactions' => new DebitTransactions($this->type),
        ];
    }
}
