<?php

namespace Modules\Expenses\Listeners;

use App\Traits\Jobs;
use Modules\Expenses\Jobs\CreateDocumentItemAddition;
use Modules\Expenses\Models\ExpenseClaim;

class DocumentItemCloned
{
    use Jobs;

    public function handle($clone, $src)
    {
        if ($src->document->type !== ExpenseClaim::TYPE) {
            return;
        }

        $this->dispatch(new CreateDocumentItemAddition([
            'company_id'       => $clone->company_id,
            'document_item_id' => $clone->id,
            'expense_date'     => $src->expense_claim_addition->expense_date,
        ]));
    }
}
