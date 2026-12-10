<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Models\DocumentModifiers;
use Modules\Inventory\Models\DocumentModifierTaxes;


class CreateDocumentModifiers extends Job implements HasOwner, HasSource, ShouldCreate
{

    protected $modifier;

    public function __construct($request, $modifier)
    {
        $this->request = $request;
        $this->modifier = $modifier;
    }

    public function handle(): DocumentModifiers
    {
        DB::transaction(function () {

            $data = $this->prepareData($this->request);

            $this->model = DocumentModifiers::create($data);

            $taxes = $this->modifier['taxes'] ?? [];
            $document_modifier_taxes = [];

            foreach ($taxes as $tax) {
                $actual_price_item = $this->modifier['price'] * $data['quantity'] * $this->modifier['quantity'];
                $tax_amount = $actual_price_item * ($tax['rate'] / 100);

                $payload = [
                    'company_id' => company_id(),
                    'tax_id' => $tax['id'],
                    'document_id' => $this->model->document_id,
                    'document_modifier_id' => $this->model->id,
                    'name' => $tax['name'],
                    'amount' => $tax_amount,
                ];

                $document_taxes = DocumentModifierTaxes::create($payload);
                $document_modifier_taxes[] = $document_taxes;
                
                
            }
        });

        return $this->model;
    }


    private function prepareData($data)
    {
        $data['company_id']         = company_id();
        $data['modifier_id']        = $this->modifier['id'];
        $data['type']               = $this->modifier['type'];
        $data['name']               = $this->modifier['name'];
        $data['price']              = $this->modifier['price'];

        $data['discount']           = $this->modifier['discount'] ?? 0;

        $modifier = Modifier::find($this->modifier['id']);
        $taxes = $modifier->taxes;
        $tax_amount = 0;
        $item_tax_total = 0;
        $actual_price_item = $this->modifier['price'] * $data['quantity'] * $this->modifier['quantity'];

        foreach ($taxes as $tax) {
            $tax_amount = $actual_price_item * ($tax->tax->rate / 100);
            $item_tax_total += $tax_amount;
        }

        $data['tax']                = $this->modifier['tax'] ?? $item_tax_total;

        $data['quantity']           = $this->modifier['quantity'] * $data['quantity'];
        $data['total']              = $this->modifier['price'] * $data['quantity'] + $item_tax_total;

        return $data;
    }



}

