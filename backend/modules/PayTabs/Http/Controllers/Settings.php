<?php

namespace Modules\PayTabs\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Setting\Currency;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Modules\PayTabs\Models\PaymentGatewayResponse;

class Settings extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit(Request $request)
    {

        $settings = [];
        $currency = Currency::enabled()->pluck('code', 'code');

        return view('pay-tabs::settings', compact('settings','currency'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request): JsonResponse
    {
        $alias = 'pay-tabs';
        $fields = $request->only(['profile_id', 'server_key', 'currency',"enabled"]);

        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }

        setting()->save();

        $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

        $response = [
            'status'   => null,
            'success'  => true,
            'error'    => false,
            'message'  => $message,
            'data'     => null,
            'redirect' => route('pay-tabs.settings.edit'),
        ];

        flash($message)->success();

        return response()->json($response);

    }


}
