<?php

namespace Modules\CreditDebitNotes\Exports\Sheets;

use App\Abstracts\Export;
use App\Models\Document\DocumentItem as Model;

class CreditItems extends Export
{
    public function collection()
    {
        return Model::with('document', 'item')->creditNote()->collectForExport($this->ids, null, 'document_id');
    }

    public function map($model): array
    {
        $document = $model->document;

        if (empty($document)) {
            return [];
        }

        $model->document_number = $document->document_number;
        $model->item_name = $model->item->name;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'document_number',
            'item_name',
            'quantity',
            'price',
            'total',
            'tax',
        ];
    }
}
