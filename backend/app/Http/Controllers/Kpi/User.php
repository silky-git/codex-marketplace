<?php

namespace App\Http\Controllers\Kpi;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Kpi\Auth\Operator;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use App\View\Components\Form\Group\Select;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\Kpi\CashRegisterTableResource;
use Illuminate\Support\Facades\Log;

class User extends Controller
{


    public function index(Request $request)
    {

        $users = Operator::paginate(25);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => null,
            'data' => [
                "users" => $users,
            ],
            'redirect' => null,
        ]);
    }


    public function store(Request $request)
    {

        //validate user name and email tenant_id is array and required and password

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:operator_users',
            'tenant_ids' => 'required|array',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $username = strtolower(str_replace(" ", "_", $request->name));
        $request->merge([
            'locale' => 'en-GB',
            'enabled' => 1,
            'username' => $username,
            'landing_page' => 'kpi.dashboard.index',
        ]);

        DB::beginTransaction();
        try {
            $user = Operator::create($request->all());
            $user->companies()->sync($request->tenant_ids);

            $settings = [
                [
                    'key' => 'operator.categories',
                    'value' => NULL,
                ],
                [
                    'key' => 'operator.date_range',
                    'value' => json_encode(["from" => Carbon::now()->startOfMonth()->format('Y-m-d'), "to" => Carbon::now()->endOfMonth()->format('Y-m-d')]),
                ],
                [
                    'key' => 'operator.tenant',
                    'value' => NULL,
                ],
                [
                    'key' => 'operator.time',
                    'value' => NULL,
                ],
                [
                    'key' => 'operator.top_categories',
                    'value' => NULL,
                ],
            ];


            $user->settings()->createMany($settings);



            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'success' => false,
                'error' => true,
                'message' => "User Creation Failed",
                'data' => null,
                'redirect' => null,
            ]);
        }


        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => "User Created Successfully",
            'data' => [
                "user" => $user,
            ],
            'redirect' => null,
        ]);
    }


    public function destroy(Request $request)
    {
        $response = [
            'status' => false,
            'success' => false,
            'error' => true,
            'message' => null,
        ];

        $user =  Operator::find($request->user);
        if (empty($user)) {
            $response['message'] = "User Not Found";
            return response()->json($response);
        } else if ($user->id == operator()->id) {
            $response['message'] = "You can't delete yourself";
            return response()->json($response);
        }


        DB::beginTransaction();
        try {
            $user->companies()->detach();
            $user->settings()->delete();
            $user->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $response['message'] = "User Delete Failed";
            return response()->json($response);
        }

        $response['status'] = true;
        $response['success'] = true;
        $response['error'] = false;
        $response['message'] = "User Deleted Successfully";

        return response()->json($response);
    }

    public function show(Request $request)
    {
        $response = [
            'status' => false,
            'success' => false,
            'error' => true,
            'message' => null,
            "data" => null,
        ];

        //$user = Operator::find($request->user);
        $user = Operator::with('role')->find($request->user);
        if (empty($user)) {
            $response['message'] = "User Not Found";
            return response()->json($response);
        }
        $user->tenant_ids = $user->companies()->pluck('id')->toArray();

        $response['status'] = true;
        $response['success'] = true;
        $response['error'] = false;
        $response['message'] = "User Found";
        $response['data'] = $user->only(['id', 'name', 'username', 'enabled', 'email', 'tenant_ids', 'role']);

        return
            response()->json($response);
    }

    public function update(Request $request)
    {
        $response = [
            'status' => false,
            'success' => false,
            'error' => true,
            'message' => null,
            "data" => null,
        ];

        $user = Operator::find($request->user);

        if (empty($user)) {
            $response['message'] = "User Not Found";
            return response()->json($response);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:operator_users,email,' . $user->id,
            'tenant_ids' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $user->update($request->all());
            $user->companies()->sync($request->tenant_ids);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            Log::alert($e->getMessage());
            $response['message'] = "User Update Failed";
            return response()->json($response);
        }


        $response['status'] = true;
        $response['success'] = true;
        $response['error'] = false;
        $response['message'] = "User Updated Successfully";
        $response['data'] = [
            "user" => $user->only(['id', 'name', 'email', 'tenant_ids'])
        ];


        return response()->json($response);
    }
}
