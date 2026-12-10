<?php

namespace Modules\Expenses\Observers;

use App\Abstracts\Observer;
use App\Models\Document\Document as Model;
use Modules\Expenses\Models\ExpenseClaim;

class Document extends Observer
{
    public function updating(Model $document)
    {
        if ($this->isNotValidType($document->type)) {
            return;
        }

        if ($document->status === 'received') {
            $document->status = 'approved';
        }
    }

    private function isNotValidType(string $type): bool
    {
        return $type !== ExpenseClaim::TYPE;
    }
}
