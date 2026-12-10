<?php

namespace Modules\Inventory\Jobs\Variants;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\VariantValue;

class CreateVariantValue extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): VariantValue
    {
        $variantValueSalla = VariantValue::where('created_from', 'salla::ui')->where('name', $this->request->name)->where('variant_id', $this->request->variant_id)->where('company_id', $this->request->company_id)->first();

        if(!$variantValueSalla){
            $this->model = VariantValue::create($this->request->all());
        }
        return $this->model;
    }
}
