<?php

namespace Modules\CreditDebitNotes\Imports\Sheets;

use App\Abstracts\Import;
use App\Http\Requests\Document\Document as Request;
use Modules\CreditDebitNotes\Models\CreditNote as Model;
use Illuminate\Support\Str;

class CreditNote extends Import
{
    public function model(array $row)
    {
        return new Model($row);
    }

    public function map($row): array
    {
        if ($this->isEmpty($row, 'document_number')) {
            return [];
        }

        $row = parent::map($row);

        $row['document_number'] = $row['document_number'];
        $row['category_id'] = $this->getCategoryId($row, 'income');
        $row['contact_id'] = $this->getContactId($row, 'customer');
        $row['currency_code'] = $this->getCurrencyCode($row);
        $row['type'] = Model::TYPE;

        return $row;
    }

    public function rules(): array
    {
        $rules = (new Request())->rules();

        $rules['document_number'] = Str::replaceFirst('unique:documents,NULL', 'unique:documents,document_number', $rules['document_number']);
        $rules['currency_rate'] = 'required';

        unset($rules['document_number'], $rules['issued_at'], $rules['type'], $rules['items']);

        return $this->replaceForBatchRules($rules);
    }
}
