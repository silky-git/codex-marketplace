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
use Modules\Pos\Http\Requests\ExhibitionSettings as Request;

class ExhibitionSettings extends Controller
{
    use \App\Traits\Modules;

    public function edit()
    {
        $exhibitions_integration = ExhibitionsIntegration::where('company_id', company()->id)->first();
        return view('pos::exhibition_integration_settings',compact('exhibitions_integration'));
    }

    public function update(Request $request): JsonResponse
    {
        $alias = 'pos.exhibition';

        $fields = $request->only([
            "enable_exhibition_integration",
            "exhibition_client_secret",
            "exhibition_client_id",
            "exhibition_port_code",
            "exhibition_declaration_number",
            "exhibition_declaration_date",
        ]);


        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }

        setting()->save();

        try {
            $e = new ExhibitionDispatchesService();

            $response = $e->declareExhibitionDispatch();
            $message = (
                isset($response['header']['status']['code']) && isset($response['header']['status']['description'])
            )
                ? $response['header']['status']['code'] . " -- " . $response['header']['status']['description'] . " --  requestId " . $response['header']['requestID']
                : "Success";

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => $response["result"] ?? [],
                'message'   => $message,
                'redirect' => route('pos.exhibition.settings.edit'),
            ];

            flash($response['message'])->success()->important();
        } catch (\Throwable $th) {
            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => [],
                'message'   => $th->getMessage(),
                'redirect' => route('pos.exhibition.settings.edit'),
            ];
            flash($th->getMessage())->error()->important();
        }

        return response()->json($response);
    }
}
