<?php

namespace Modules\Inventory\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\QualityMeasure;

class CreateQualityMeasures extends Job implements HasOwner, HasSource, ShouldCreate
{
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->request->all();
        $this->model = QualityMeasure::create($data);

        return $this->model;
    }
}
