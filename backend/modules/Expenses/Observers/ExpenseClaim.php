<?php

namespace Modules\Expenses\Observers;

use App\Abstracts\Observer;
use Modules\Expenses\Models\ExpenseClaim as Model;

class ExpenseClaim extends Observer
{
    public function deleted(Model $document)
    {
        $document->details()->delete();
    }
}
