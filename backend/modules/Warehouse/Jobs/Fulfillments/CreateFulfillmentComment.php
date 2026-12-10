<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\DocumentFulfillmentComment;

class CreateFulfillmentComment extends Job implements ShouldCreate
{
    public $comment;
    public function __construct(array $comment)
    {
        $this->comment = $comment;
    }
    public function handle(): DocumentFulfillmentComment
    {
        return DocumentFulfillmentComment::create([
            'document_fulfillment_id' => $this->comment['document_fulfillment_id'],
            'comment' => $this->comment['comment'],
            'commented_by' => $this->comment['commented_by']
        ]);
    }
}
