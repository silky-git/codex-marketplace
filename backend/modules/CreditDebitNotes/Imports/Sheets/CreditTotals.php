<?php

namespace Modules\CreditDebitNotes\Imports\Sheets;

use App\Abstracts\Import;
use App\Http\Requests\Document\DocumentTotal as Request;
use App\Models\Document\Document;
use App\Models\Document\DocumentTotal as Model;

class CreditTotals extends Import
{
    private $TYPE;

    public function __construct($type)
    {
        $this->TYPE = $type;
    }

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

        $row['document_id'] = (int) Document::creditNote()->number($row['document_number'])->pluck('id')->first();

        $row['type'] = $this->TYPE;

        return $row;
    }

    public function rules(): array
    {
        $rules = (new Request())->rules();

        $rules['document_number'] = 'required|string';

        unset($rules['document_id']);

        return $rules;
    }
}
