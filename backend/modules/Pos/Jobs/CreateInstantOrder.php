<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use App\Models\Common\Item;

class CreateInstantOrder extends Job
{
    use Documents;

    protected $document;

    public function __construct($document)
    {
        $this->document = $document;
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function handle()
    {
        \DB::transaction(function () {
            $items = $this->document->items;
                
                foreach($items as $item){
                    $item = Item::find($item->item_id);
                    $item->type = 'temp';
                    $item->enabled = 0;
                    $item->save();
                }
        });

        return $this->model;
    }
}
