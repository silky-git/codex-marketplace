<?php

namespace Modules\Warehouse\Exports;

use App\Abstracts\Export;
use Modules\Warehouse\Models\DocumentFulfillment;

class ExportFulfillments extends Export
{
    public function collection()
    {
        return DocumentFulfillment::with(
            ['document' => function ($query) {
                $query->with('category');
            }, 'warehouse']
        )->collectForExport($this->ids);
    }

    public function map($model): array
    {
        $model->warehouse = $model->warehouse?->name;
        $model->document_number = $model->document?->document_number;
        $model->purchase_order_number = $model->document?->order_number;
        $model->document_status = $model->document?->status;
        $model->issued_at = $model->document?->issued_at;
        $model->due_at = $model->document?->due_at;
        $model->amount = $model->document?->amount;
        $model->currency_code = $model->document?->currency_code;
        $model->currency_rate = $model->document?->currency_rate;
        $model->category = $model->document?->category?->name;
        $model->contact_name = $model->document?->contact_name;
        $model->contact_email = $model->document?->contact_email;
        $model->contact_tax_number = $model->document?->contact_tax_number;
        $model->contact_phone = $model->document?->contact_phone;
        $model->contact_address = $model->document?->contact_address;
        $model->contact_country = $model->document?->contact_country;
        $model->contact_state = $model->document?->contact_state;
        $model->contact_zip_code = $model->document?->contact_zip_code;
        $model->contact_city = $model->document?->contact_city;
        $model->notes = $model->document?->notes;
        $model->footer = $model->document?->footer;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'name',
            'status',
            'prepare_date',
            'delivery_type',
            'purchase_order_number',
            'reference_number',
            'document_status',
            'issued_at',
            'due_at',
            'amount',
            'currency_code',
            'currency_rate',
            'category',
            'contact_name',
            'contact_email',
            'contact_tax_number',
            'contact_phone',
            'contact_address',
            'contact_country',
            'contact_state',
            'contact_zip_code',
            'contact_city',
            'notes',
            'footer',
        ];
    }
}
