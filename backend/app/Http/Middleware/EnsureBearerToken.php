<?php

namespace App\Http\Middleware;

use App\Models\PartnersApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EnsureBearerToken
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('ensure.api.token:scopeName')
     */
    public function handle(Request $request, Closure $next, string $scope = 'default')
    {
        $auth = $request->header('Authorization');
        if (!is_string($auth) || !str_starts_with($auth, 'Bearer ')) {
            return response()->json(['message' => 'Bearer token is required.'], 401);
        }

        $plain = substr($auth, 7);
        if ($plain === '') {
            return response()->json(['message' => 'Bearer token is required.'], 401);
        }

        $hash = hash('sha256', $plain);

        $token = PartnersApiToken::query()
            ->where('token_hash', $hash)
            ->where('enabled', true)
            ->first();

        if (!$token) {
            return response()->json(['message' => 'Invalid token.'], 401);
        }

        if ($token->expires_at && now()->greaterThan($token->expires_at)) {
            return response()->json(['message' => 'Token expired.'], 401);
        }

        $scopes = (array) ($token->scopes ?? []);
        $allowed = in_array('*', $scopes, true) || in_array($scope, $scopes, true);

        if (!$allowed) {
            return response()->json(['message' => 'Token scope not allowed.'], 403);
        }

        // Optionally mark last used (best-effort, ignore failures)
        try {
            $token->forceFill(['last_used_at' => Carbon::now()])->save();
        } catch (\Throwable $e) {
            // ignore
        }

        // Attach token info to request for downstream usage if needed
        $request->attributes->set('api_token_id', $token->id);
        $request->attributes->set('api_token_scope', $scope);

        return $next($request);
    }
}
