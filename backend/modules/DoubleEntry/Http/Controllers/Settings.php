<?php

namespace Modules\DoubleEntry\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Response;
use Modules\DoubleEntry\Http\Requests\Setting as Request;
use Modules\DoubleEntry\Models\Account;
use Modules\DoubleEntry\Models\DEClass;
use Modules\DoubleEntry\Models\Type;

class Settings extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit()
    {
        $account_options = $type_options = [];

        $accounts = Account::select(['type_id', 'code', 'name'])->enabled()->get();
        $types = Type::all(['id', 'class_id', 'name']);
        $classes = DEClass::all(['id', 'name']);

        $classes_plucked = $classes->pluck('name', 'id')->map(function ($name) {
            return trans($name);
        })->toArray();

        $types_plucked = $types->pluck('name', 'id')->map(function ($name) {
            return trans($name);
        })->toArray();

        foreach ($accounts as $account) {
            if (!isset($types_plucked[$account->type_id])) {
                continue;
            }

            $account_options[$types_plucked[$account->type_id]][$account->code] = $account->code . ' - ' . $account->trans_name;
        }

        foreach ($types as $type) {
            if (!isset($classes_plucked[$type->class_id])) {
                continue;
            }

            $type_options[$classes_plucked[$type->class_id]][$type->id] = trans($type->name);
        }

        $va = Account::select(['code', 'name','id'])->code("5000")->with("sub_accounts")->enabled()->get();
        $ca = Account::select(['code', 'name','id'])->code("5001")->with("sub_accounts")->enabled()->get();
        
        $vendor_accounts = [];
        $customer_accounts = [];
        foreach($va as $v){
            foreach($v->sub_accounts as $sub){
                $vendor_accounts[$v->name][$sub->code] = $sub->code . ' - ' . $sub->trans_name;
            }
        }

        foreach($ca as $c){
            foreach($c->sub_accounts as $csub){
                $customer_accounts[$c->name][$csub->code] = $csub->code . ' - ' . $csub->trans_name;
            }
        }


        return view('double-entry::settings.edit', compact('account_options', 'type_options',"vendor_accounts","customer_accounts"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request $request
     *
     * @return Response
     */
    public function update(Request $request)
    {
        $names = [
            'accounts_receivable',
            'accounts_payable',
            'accounts_sales',
            'accounts_expenses',
            'accounts_sales_discount',
            'accounts_purchase_discount',
            'accounts_owners_contribution',
            'types_bank',
            'types_tax',
            'journal.number_prefix',
            'journal.number_digit',
            'journal.number_next',
            'customer_account',
            'vendor_account',
        ];

        foreach ($names as $name) {
            $settingValue = $request[str_replace('.', '_', $name)];
            if($name == 'vendor_account' || $name == 'customer_account'){
                $settingValue = Account::code($settingValue)->first()?->id;
            }
            setting()->set('double-entry.' . $name, $settingValue);
        }

        setting()->save();

        $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

        $data = [
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => $message,
            'data' => null,
            'redirect' => url()->previous(),
        ];

        flash($message)->success();

        return response()->json($data);
    }
}
