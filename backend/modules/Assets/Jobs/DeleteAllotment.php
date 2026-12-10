<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use Modules\Assets\Models\Allotment;

class DeleteAllotment extends Job
{
    protected $allotment;

    public function __construct($allotment)
    {
        $this->allotment = $allotment;
    }

    public function handle(): Allotment
    {
        $this->allotment->delete();

        return $this->allotment;
    }
}
