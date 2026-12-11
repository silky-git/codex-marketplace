<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class NexusLaunchController
{
    public function __invoke(Request $request, $company_id)
    {
        $user = $request->user('api');
        abort_unless($user && $user->email, 401);
        abort_unless($user->companies()->whereKey($company_id)->exists(), 403);

        $origin = rtrim((string) config('nexus.origin'), '/');
        $parts = parse_url($origin);
        abort_unless(is_array($parts) && ($parts['scheme'] ?? '') === 'https' &&
            isset($parts['host']) && !isset($parts['path']) && !isset($parts['user']) &&
            !isset($parts['pass']) && !isset($parts['query']) && !isset($parts['fragment']), 503);
        $key = config('nexus.company_keys', [])[$company_id] ?? null;
        abort_unless(is_string($key) && $key !== '', 403);

        try {
            $upstream = Http::acceptJson()->withToken($key)->timeout(8)
                ->withOptions(['allow_redirects' => false])
                ->post($origin . '/api/v1/launch-tickets', ['email' => $user->email]);
        } catch (ConnectionException $exception) {
            abort(503);
        }
        if (in_array($upstream->status(), [403, 404], true)) {
            abort(403);
        }
        $ticket = $upstream->json('ticket');
        $action = $origin . '/session/launch';
        abort_unless($upstream->ok() && is_string($ticket) &&
            preg_match('/^[A-Za-z0-9_-]{43}$/D', $ticket) &&
            $upstream->json('form_action') === $action, 503);

        return (new JsonResponse(['success' => true, 'data' => [
            'form_action' => $action,
            'ticket' => $ticket,
        ]]))->header('Cache-Control', 'private, no-store');
    }
}
