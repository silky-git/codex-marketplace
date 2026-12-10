<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Models\ModifierTax;


class CreateModifiers extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Modifier
    {
        DB::transaction(function () {
            
            $data = $this->request->all();
            
            $data['company_id'] = company_id();
            
            $this->model = Modifier::create($data);

            // if has taxes ids then create ModfierTax
            if (isset($data['tax_ids'])) {
                $taxes_ids = $data['tax_ids'];

                foreach ($taxes_ids as $key => $tax_id) {
                    ModifierTax::create([
                        'company_id' => company_id(),
                        'modifier_id' => $this->model->id,
                        'tax_id' => $tax_id,
                        'created_from' => source_name()
                    ]);
                }
            }

        });

        return $this->model;
    }
}
