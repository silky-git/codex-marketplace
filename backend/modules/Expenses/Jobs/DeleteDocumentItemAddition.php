<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use Illuminate\Support\Facades\DB;
use Modules\Expenses\Events\DocumentItemAdditionDeleted;
use Modules\Expenses\Events\DocumentItemAdditionDeleting;
use Modules\Expenses\Models\DocumentItemAddition;

class DeleteDocumentItemAddition extends Job
{
    private $document_item_addition;

    public function __construct(DocumentItemAddition $document_item_addition)
    {
        $this->document_item_addition = $document_item_addition;
    }

    public function handle(): DocumentItemAddition
    {
        event(new DocumentItemAdditionDeleting($this->document_item_addition));

        DB::transaction(function () {
            $this->document_item_addition->delete();
        });

        event(new DocumentItemAdditionDeleted($this->document_item_addition));

        return $this->document_item_addition;
    }
}
