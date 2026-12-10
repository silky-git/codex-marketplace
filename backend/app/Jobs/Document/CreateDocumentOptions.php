<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\Document;
use App\Models\Document\DocumentOptions;
use App\Traits\Currencies;
use App\Traits\DateTime;

class CreateDocumentOptions extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Currencies, DateTime;

    protected $document;
    protected $options;

    public function __construct(Document $document, $options)
    {
        $this->document = $document;
        $this->options = $options;
    }

    public function handle(): void
    {
        foreach ($this->options as $key => $value) {

            DocumentOptions::create([
                'document_id' => $this->document->id,
                'key' => $key,
                'value' => $value,
            ]);
        }
    }
}
