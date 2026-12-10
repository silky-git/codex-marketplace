<?php

namespace Modules\Shopify\Http\Controllers;

use App\Models\Banking\Account;
use App\Models\Setting\Category;
use App\Abstracts\Http\Controller;
use Modules\Shopify\Http\Requests\Setting as Request;
use Illuminate\Http\Response;

class Settings extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit()
    {
        $accounts = Account::enabled()->pluck('name', 'id');
        $product_categories = Category::enabled()->type('item')->pluck('name', 'id');
        $invoice_categories = Category::enabled()->type('income')->pluck('name', 'id');

        return view('shopify::edit', compact('accounts', 'product_categories', 'invoice_categories'));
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
        foreach ($request->request as $key => $value) {
            if ($key == '_token' || $key == 'company_id' || $key == '_method' || $value === null) {
                continue;
            }

            setting()->set('shopify.' . $key, $value);
        }

        setting()->save();

        flash(trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]))->success();

        return response()->json([
            'success' => true,
            'error' => false,
            'redirect' => route('shopify.settings.edit'),
        ]);
    }
}
