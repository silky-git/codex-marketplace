<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TokenLoginMarketplace
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1) Must have bearer token
        if (!$request->bearerToken()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            /**
             * 2) Let Passport validate the token using the "api" guard.
             *    This uses Laravel\Passport\Guards\TokenGuard internally.
             */
            $apiGuard = Auth::guard('api');

            // Ensure guard uses the current request
            if (method_exists($apiGuard, 'setRequest')) {
                $apiGuard->setRequest($request);
            }

            $user = $apiGuard->user();

            if (!$user) {
                return response()->json(['error' => 'Invalid token'], 401);
            }

            // 3) Create WEB session login
            Auth::guard('web')->login($user);

            // 4) Regenerate session (web middleware must be present)
            $request->session()->regenerate();

            return $next($request);
        } catch (\Throwable $e) {
            // If Passport throws (expired/revoked/invalid), you end up here
            return response()->json(['error' => 'Invalid token'], 401);
        }
    }
}
