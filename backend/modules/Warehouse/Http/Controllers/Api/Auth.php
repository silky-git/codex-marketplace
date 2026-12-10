<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\ApiController;
use App\Models\Common\Company;
use Illuminate\Support\Carbon;
use Modules\Warehouse\Http\Requests\Api\WarehouseLoginRequest;
use Modules\Warehouse\Traits\MobileApiResponse;

class Auth extends ApiController
{
    use MobileApiResponse;
    # Login User
    public function login(WarehouseLoginRequest $request)
    {
        if (isset($request->email) && !auth()->attempt($request->only(["email", "password"]))) {
            return $this->authFailedResponse();
        } else if (isset($request->username) && !auth()->attempt(['name' => $request->username, 'password' => $request->password])) {
            return $this->authFailedResponse();
        }

        # Get user object
        $user = user();

        $company = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->first();
        });

        $company = Company::find($company->id);

        $token_name = "DN_$request->device_name-DT_$request->device_token";

        $accessToken = $user->createToken($token_name);

        $date = Carbon::now();

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey("Successfully logged!"),
            $code =  200,
            $data = [
                'user' => collect($user)
                    ->put('access_token', $accessToken)
                    ->put("companies", [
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
                        'timestamp' => $date->timestamp,
                        'timezone' => $date->tzName,
                    ])->except(["companies" . "landing_page", "created_from", "created_by", "deleted_at", "email_verified_at"]),
            ]
        );
    }

    # Logout
    public function logout(Request $request)
    {
        $token = $request->user()->token();

        $token->revoke();

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey("You have been successfully logged out!"),
            $code =  201,
            $data = null
        );
    }

    # Auth failed response
    private function authFailedResponse()
    {
        return $this->JsonResponse(
            $state = false,
            $message = $this->translationsViaReqKey("auth.failed"),
            $code =  401,
            $data = null,
            $error = $this->translationsViaReqKey("auth.failed"),
        );
    }
}
