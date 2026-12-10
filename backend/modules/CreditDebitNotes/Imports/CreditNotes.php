<?php

namespace Modules\CreditDebitNotes\Imports;

use App\Abstracts\ImportMultipleSheets;
use Modules\CreditDebitNotes\Imports\Sheets\CreditNote as Base;
use Modules\CreditDebitNotes\Imports\Sheets\CreditItems;
use Modules\CreditDebitNotes\Imports\Sheets\CreditItemTaxes;
use Modules\CreditDebitNotes\Imports\Sheets\CreditHistories;
use Modules\CreditDebitNotes\Imports\Sheets\CreditTotals;
use Modules\CreditDebitNotes\Imports\Sheets\CreditTransactions;
use Modules\CreditDebitNotes\Models\CreditNote;

class CreditNotes extends ImportMultipleSheets
{

    protected $type = CreditNote::TYPE;

    public function sheets(): array
    {
        return [
            'credit_note' => new Base(),
            'credit_items' => new CreditItems( $this->type ),
            'credit_item_taxes' => new CreditItemTaxes( $this->type ),
            'credit_histories' => new CreditHistories( $this->type ),
            'credit_totals' => new CreditTotals( $this->type ),
            'credit_transactions' => new CreditTransactions($this->type),
        ];
    }
}
