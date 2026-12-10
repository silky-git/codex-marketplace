<?php

namespace App\Http\Controllers\Kpi\API;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Kpi\Auth\Operator;

class Login extends Controller
{
    public function store(Request $request)
    {
        //$user = Operator::where('email', $request->email)->first();
        
        $user = Operator::with([
            'role.permissions:id,name,display_name'
        ])->where('email', $request->email)->first();  

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        if (!$user->enabled) {
            $user->tokens()->delete();
            return response()->json([
                'success' => false,
                'message' => 'User account is disabled. All active sessions have been cleared.'
            ], 403);
        }

        $tokenResult = $user->createToken('KpiToken');
        $token = $tokenResult->accessToken;

        $company = $user->companies()->first();

        if (!$company) {
            $tokenResult->token->revoke();
            return response()->json(['success' => false, 'message' => 'User has no company assigned'], 404);
        }
        /*
        return response()->json([
            'success' => true,
            'token' => $token,
            'company_id' => $company->id,
            'user' => $user,
        ]);*/
        return response()->json([
        'success' => true,
        'token' => $token,
        'company_id' => $company->id,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'last_logged_in_at' => $user->last_logged_in_at,
            'locale' => $user->locale,
            'is_admin' => $user->is_admin,
            'is_alula' => $user->is_alula,
            'landing_page' => $user->landing_page,
            'enabled' => $user->enabled,
            'operator_role_id' => $user->operator_role_id,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
            'deleted_at' => $user->deleted_at,
            'permissions' => $user->role->permissions->map(function ($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'display_name' => $permission->display_name,
                ];
            })->values(),
            'role' => [
                'id' => $user->role->id,
                'display_name' => $user->role->display_name,
            ],
         ],
       ]);
    }

    public function destroy(Request $request)
    {
        $user = Auth::guard('operator')->user();

        if ($user) {
            $user->token()->revoke();
            return response()->json([
                'success' => true,
                'message' => 'Successfully logged out'
            ]);
        }

        return response()->json(['success' => false], 401);
    }
}
