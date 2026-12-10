<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class DocumentItemAdditionCreated extends Event
{
    public $document_item_addition;

    public $request;

    public function __construct($document_item_addition, $request)
    {
        $this->document_item_addition = $document_item_addition;
        $this->request = $request;
    }
}
