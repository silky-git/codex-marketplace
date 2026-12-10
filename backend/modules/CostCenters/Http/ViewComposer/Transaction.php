<?php

/*
    * this  for cost  module append the dropdown list of cost center in the invoice
    *
    */

namespace Modules\CostCenters\Http\ViewComposer;

use App\Traits\Modules;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\Banking\Transaction as TransactionModel;
use Modules\CreditDebitNotes\Models\DebitNote;
use Modules\CreditDebitNotes\Models\CreditNote;
use App\Models\Document\Document as DocumentModel;
use Modules\CostCenters\Models\CostCenter as CostCenterModel;

class Transaction
{

    use Modules;

    public function compose(View $view)
    {
        $alias = 'cost-centers';

        if (!$this->moduleIsEnabled($alias)) {
            return;
        }

        $request = request();
        // dd($request->is('*/banking/transactions/create/*'));

        if ($this->isNotValidTransactionType(Str::singular((string) $request->segment(3)))) {
            return;
        }

        $cost_centers = [];
        $section = "costs_input_start";
        $view_file = "cost-centers::partials.accordion_cost_center";
        CostCenterModel::IsNotSubCostCenter()->enabled()->get()->each(function ($cost_center) use (&$cost_centers) {
                $cost_centers[$cost_center->name] = collect($cost_center->children)->pluck('name', 'id')->toArray();
        });

        $data = compact("cost_centers");
        $content = view($view_file, $data);

        $view->getFactory()->startPush($section, $content);
    }



    protected function isNotValidTransactionType($transaction)
    {
        $request = request();

        $transaction_type = [
            TransactionModel::INCOME_TYPE,
            TransactionModel::EXPENSE_TYPE,
        ];

        return !in_array($request->type, $transaction_type) && !$request->is('*/banking/transactions/create');
    }
}
