<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Inventory\Models\ModifierModifiers;


class CreateModifiersGroup extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): ModifierGroup
    {
        DB::transaction(function () {

            $data = $this->request->all();
            $data['company_id'] = company_id();
            $this->model = ModifierGroup::create($data);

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
