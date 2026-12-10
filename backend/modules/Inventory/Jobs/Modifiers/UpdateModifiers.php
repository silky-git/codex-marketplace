<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Models\ModifierTax;

class UpdateModifiers extends Job implements ShouldUpdate
{
    public function handle(): Modifier
    {
        $this->prepareRequest();
        \DB::transaction(function () {
            $this->model->update($this->request->all());

            if (isset($this->request->tax_ids)) {
                $taxes_ids = $this->request->tax_ids;
                ModifierTax::where('modifier_id', $this->model->id)->delete();

                if (!empty($taxes_ids)) {
                    foreach ($taxes_ids as $key => $tax_id) {
                        ModifierTax::create([
                            'company_id' => company_id(),
                            'modifier_id' => $this->model->id,
                            'tax_id' => $tax_id,
                            'created_from' => source_name()
                        ]);
                    }
                }
            }
        });

        return $this->model;
    }

    public function prepareRequest()
    {
        $this->request['tax_ids'] = $this->request->tax_ids ?? [];
    }

    public function getRelationships()
    {
        $rels = [
            'transactions' => 'transactions',
        ];

        return $this->countRelationships($this->warehouse, $rels);
    }
}
