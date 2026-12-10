<?php

namespace Modules\CreditDebitNotes\Exports\Sheets;

use App\Abstracts\Export;
use Modules\CreditDebitNotes\Models\DebitNote as Model;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DebitNote extends Export implements WithColumnFormatting
{
    public function collection()
    {
        return Model::with('contact', 'transactions', 'category')->collectForExport($this->ids, ['issued_at' => 'desc']);
    }

    public function map($model): array
    {
        $model->category_name = $model->category->name;
        $model->issued_at = $model->issued_at;
        $model->amount = $model->amount;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'document_number',
            'type',
            'status',
            'issued_at',
            'due_at',
            'amount',
            'currency_code',
            'currency_rate',
            'category_name',
            'contact_name',
            'contact_email',
            'notes',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_DATE_YYYYMMDD,
            'E' => NumberFormat::FORMAT_DATE_YYYYMMDD,
        ];
    }
}
