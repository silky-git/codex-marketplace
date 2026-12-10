<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Inventory\Models\ModifierModifiers;


class UpdateModifiersGroup extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function __construct(ModifierGroup $model, $request)
    {
        // dd($model->id);
        
        $this->model = $model;
        $this->request = $request;
    }


    public function handle(): ModifierGroup
    {
        DB::transaction(function () {

            $this->model->update($this->request->all());

            // Delete existing ModifierModifiers records for the group
            $this->model->modifiers()->delete();

            // Create new ModifierModifiers records from the request
            foreach ($this->request->modifiers as $modifier) {
                ModifierModifiers::create([
                    'modifier_group_id' => $this->model->id,
                    'modifier_id' => $modifier,
                ]);
            }
        });

        return $this->model;
    }
}
