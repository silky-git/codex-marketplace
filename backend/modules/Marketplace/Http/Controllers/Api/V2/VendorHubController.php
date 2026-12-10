<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use Illuminate\Routing\Controller as BaseController;
use Modules\Marketplace\Http\Traits\GeneralTrait;
use Illuminate\Support\Facades\Auth;

use App\Models\Auth\User;
use Illuminate\Http\Request;
use Laravel\Passport\TokenRepository;

class VendorHubController extends BaseController
{
    use GeneralTrait;

public function vendorHubLogin(Request $request, TokenRepository $tokens)
{


    $token = $request->query('token');
    \Log::info("token",[$token]);
    if (!$token) {
        \Log::info("hello Unauthorized 1");
        return response('Unauthorized: missing token', 401);
    }

    // Extract token ID (Passport stores hashed token)
    $tokenId = explode('|', $token)[0];

    $accessToken = $tokens->find($tokenId);

    if (!$accessToken || $accessToken->revoked) {
        \Log::info("hello Unauthorized 2");

        return response('Unauthorized: invalid token', 401);
    }

    $user = User::find($accessToken->user_id);

    if (!$user) {
        \Log::info("hello Unauthorized 3");

        return response('Unauthorized: user not found', 401);
    }

    Auth::guard('web')->login($user, true);
    $request->session()->regenerate();

        \Log::info("login suceess");

        $url = route($user->landing_page, ['company_id' => company_id()]);

    return redirect($url);
}
}
