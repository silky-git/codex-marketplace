<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\DocumentModifierTaxes;

class CreateDocumentModifierTaxes extends Job implements HasOwner, HasSource, ShouldCreate
{

    public function __construct($request)
    {
        $this->request = $request;
    }
    
    public function handle(): DocumentModifierTaxes
    {
        DB::transaction(function () {

            $this->model = DocumentModifierTaxes::create($this->request->all());

        });

        return $this->model;
    }

}