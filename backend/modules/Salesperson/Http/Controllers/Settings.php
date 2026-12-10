<?php

namespace Modules\Salesperson\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Modules\Salesperson\Models\Department;
use Modules\Salesperson\Http\Requests\Setting as Request;

class Settings extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit()
    {
        $departments = Department::pluck('name', 'id');

        return view('salesperson::edit', compact('departments'));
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
        setting()->set('salesperson.default_position', $request['default_position']);

        setting()->save();

        if (config('setting.cache.enabled')) {
            Cache::forget(setting()->getCacheKey());
        }

        $response = [
            'status' => null,
            'success' => true,
            'error' => false,
            'data' => null,
            'redirect' => route('salesperson.settings.edit'),
        ];

        if ($response['success']) {

            $message = trans('messages.success.added', ['type' => trans('salesperson::general.name')]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error();
        }

        return response()->json($response);
    }
}
