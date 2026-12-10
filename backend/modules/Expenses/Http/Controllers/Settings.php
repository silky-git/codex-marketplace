<?php

namespace Modules\Expenses\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Expenses\Http\Requests\Settings as Request;

class Settings extends Controller
{
    public function edit()
    {
        return view('expenses::settings');
    }

    public function update(Request $request): JsonResponse
    {
        $alias = 'expenses.expense_claim';

        $fields = $request->except(['company_id', '_method', '_token']);

        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }

        setting()->save();

        $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

        $response = [
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => $message,
            'data' => null,
            'redirect' => url()->previous()
        ];

        flash($message)->success();

        return response()->json($response);
    }
}
