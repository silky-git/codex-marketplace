<?php

namespace Modules\Expenses\Jobs;

use App\Abstracts\Job;
use Illuminate\Support\Facades\DB;
use Modules\Expenses\Events\DocumentItemAdditionCreated;
use Modules\Expenses\Events\DocumentItemAdditionCreating;
use Modules\Expenses\Models\DocumentItemAddition;

class CreateDocumentItemAddition extends Job
{
    protected $request;

    protected $document_item_addition;

    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    public function handle()
    {
        event(new DocumentItemAdditionCreating($this->request));

        DB::transaction(function () {
            $this->document_item_addition = DocumentItemAddition::create($this->request->all());
        });

        event(new DocumentItemAdditionCreated($this->document_item_addition, $this->request));

        return $this->document_item_addition;
    }
}
