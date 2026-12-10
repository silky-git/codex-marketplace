<?php

namespace Modules\Pos\Http\Controllers;

use App\Models\Auth\User;
use App\Utilities\Modules;
use Illuminate\Support\Str;
use App\Models\Common\Contact;
use App\Models\Banking\Account;
use App\Models\Setting\Category;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Modules\Pos\Models\Deliverect;
use Modules\Pos\Jobs\CreateUserWarehouse;
use App\Services\ExhibitionDispatchesService;
use Carbon\Carbon;
use Modules\Pos\Models\ExhibitionsIntegration;
use Modules\Pos\Http\Requests\NamiSettings as Request;

class NamiSettings extends Controller
{
    use \App\Traits\Modules;

    public function edit()
    {
        return view('pos::nami_settings');
    }

    public function update(Request $request): JsonResponse
    {


        try {
            $alias = 'pos.nami';

            $fields = $request->only([
                "enable_nami",
                "terminal_ip_address",
                "terminal_port",
                "cash_register_no",
                "ecr_reference_no",
            ]);


            foreach ($fields as $key => $value) {
                setting()->set($alias . '.' . $key, $value);
            }

            setting()->save();

            $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => [],
                'message'   => $message,
                'redirect' => route('pos.nami.settings.edit'),
            ];

            flash($response['message'])->success()->important();
        } catch (\Throwable $th) {
            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => [],
                'message'   => $th->getMessage(),
                'redirect' => route('pos.nami.settings.edit'),
            ];
            flash($th->getMessage())->error()->important();
        }

        return response()->json($response);
    }
}
