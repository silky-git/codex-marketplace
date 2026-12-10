<?php

namespace App\Jobs\Common;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Common\Report;

class CreateCustomReport extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Report
    {

        \DB::transaction(function () {
            $this->model =Report::updateOrCreate(['class'=>$this->request->class],$this->request->except('class'));
        });

        return $this->model;
    }
}
