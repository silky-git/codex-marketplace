<?php

namespace App\Http\Controllers\Api\Auth;

use Illuminate\Http\Request;
use App\Models\Common\Company;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Abstracts\Http\ApiController;
use App\Http\Requests\Auth\Login as AuthLogin;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Services\LoginAttemptRateLimiterService;
use Illuminate\Support\Facades\DB;
use Modules\Pos\Models\CashRegister;

class Login extends ApiController
{

    protected $loginRateLimiterService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(LoginAttemptRateLimiterService $loginRateLimiterService)
    {
        $this->loginRateLimiterService = $loginRateLimiterService;
    }


    /**
     * Handle the incoming request.
     * @unauthenticated
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(AuthLogin $request)
    {
        $this->loginRateLimiterService->recordAttempt();
        if ($this->loginRateLimiterService->isLimitReached()) {
            return response()->json([
                'status' => 429,
                'success' => false,
                'error' => true,
                'message' => $this->loginRateLimiterService->formattedThrottleMessage(),
            ], 429);
        }

        if (!auth()->attempt($this->credentials($request))) {
            return $this->respondUnAuthorizedRequest(401, trans("auth.failed") . ' | ' . $this->loginRateLimiterService->formattedRemainingAttemptsMessage());
        }

        // Get user object
        $user = user();

        $companyRecord = $user->withoutEvents(function () use ($user) {
            return $user->companies()->first();
        });

        if (!$companyRecord || $companyRecord->enabled == 0 || $user->enabled == 0) {

            auth()->logout();
            $user->tokens()->delete();

             return response()->json([
                'success' => false,
                'code' => 403,
                'message' => 'Your account is pending approval from the Indeal team.'
            ], 403);
        }

        $company = Company::find($companyRecord->id);


        $user['open_cash_register'] = CashRegister::select('cash_registers.id', 'cash_registers.user_id', 'cash_registers.warehouse_id', 'inventory_warehouses.name as warehouse_name ')
            ->join('inventory_warehouses', 'cash_registers.warehouse_id', '=', 'inventory_warehouses.id')
            ->where('cash_registers.company_id', $company->id)
            ->where('cash_registers.user_id', $user->id)
            ->where('cash_registers.status', 'open')
            ->first() ?? null;

        $accessToken = $user->createToken('api token');
        return $this->respondLogin([
            "success" => true,
            "code" =>  200,
            "message" =>  trans("general.logged"),
            'user' => collect($user)->put("companies", [
                "id" => $company->id,
                "name" =>  $company->name,
                "domain" => $company->domain,
                "enabled" => $company->enabled,
                "city_id" =>  $company->city_id,
                "created_from" => $company->created_from,
                "created_by" =>  $company->created_by,
                "created_at" => $company->created_at,
                "updated_at" => $company->updated_at,
                "deleted_at" =>  $company->deleted_at,
                "type" => $company->type,
                "bank_type" => "RIYADH_BANK",
                "location" =>  $company->location,
                "image_url" => $company->image_url,
            ])->except(["companies" . "landing_page", "created_from", "created_by", "deleted_at", "email_verified_at"]),
            'access_token' => $accessToken,
            'role' => optional($user->roles()->where('company_id', $company->id)->first())->only(['id', 'display_name'])
        ]);
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        $credentials = $request->only('password');

        // Get username or email
        $name_or_email = $request->input('email');

        $field = filter_var($name_or_email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials[$field] = $name_or_email;

        return $credentials;
    }
}
