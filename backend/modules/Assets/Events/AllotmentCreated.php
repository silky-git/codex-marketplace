<?php

namespace Modules\Assets\Events;

use App\Abstracts\Event;
use Modules\Assets\Models\Allotment;

class AllotmentCreated extends Event
{
    /**
     * @var Allotment
     */
    public $allotment;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Allotment $allotment)
    {
        $this->allotment = $allotment;
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn(): array
    {
        return [];
    }
}
