<?php

namespace Modules\Expenses\Events;

use App\Abstracts\Event;

class DocumentItemAdditionDeleted extends Event
{
    public $document_item_addition;

    public function __construct($document_item_addition)
    {
        $this->document_item_addition = $document_item_addition;
    }
}
