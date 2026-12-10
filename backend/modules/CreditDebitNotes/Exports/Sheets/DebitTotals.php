<?php

namespace Modules\CreditDebitNotes\Exports\Sheets;

use App\Abstracts\Export;
use App\Models\Document\DocumentTotal as Model;

class DebitTotals extends Export
{
    public function collection()
    {
        return Model::with('document')->debitNote()->collectForExport($this->ids, null, 'document_id');
    }

    public function map($model): array
    {
        $document = $model->document;

        if (empty($document)) {
            return [];
        }

        $model->document_number = $document->document_number;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'document_number',
            'code',
            'name',
            'amount',
            'sort_order',
        ];
    }
}
