<?php

/*
    * this  for cost  module append the dropdown list of cost center in the invoice
    *
    */

namespace Modules\CostCenters\Http\ViewComposer;

use App\Traits\Modules;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\Document\Document as DocumentModel;
use Modules\CostCenters\Models\CostCenter as CostCenterModel;
use Modules\CreditDebitNotes\Models\DebitNote;
use Modules\CreditDebitNotes\Models\CreditNote;

class Document
{

    use Modules;

    public function compose(View $view)
    {
        $alias = 'cost-centers';

        if (!$this->moduleIsEnabled($alias)) {
            return;
        }

        $request = request();

        if ($this->isNotValidDocumentType(Str::singular((string) $request->segment(3)))) {
            return;
        }

        $cost_centers = [];
        $section = "cost_center_accordion_start";
        $view_file = "cost-centers::partials.accordion_cost_center";
        CostCenterModel::IsNotSubCostCenter()->enabled()->get()->each(function ($cost_center) use (&$cost_centers) {
                $cost_centers[$cost_center->name] = collect($cost_center->children)->pluck('name', 'id')->toArray();
        });

        $data = compact("cost_centers");
        $content = view($view_file, $data);

        $view->getFactory()->startPush($section, $content);
    }


    //we can enable cost center dropdown in based on the document type
    protected function isNotValidDocumentType($type): bool
    {
        $valid_document_types = [
            DocumentModel::INVOICE_TYPE,
            DocumentModel::BILL_TYPE,
        ];

        // if ($this->moduleIsEnabled('credit-debit-notes')) {
        //     $valid_document_types[] = CreditNote::TYPE;
        //     $valid_document_types[] = DebitNote::TYPE;
        // }

        return !in_array($type, $valid_document_types);
    }


}
