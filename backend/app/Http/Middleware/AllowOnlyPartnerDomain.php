<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowOnlyPartnerDomain
{
    /**
     * External partner domains allowed to call this endpoint.
     */
    protected array $allowedExternalHosts = [
        'partners.silkysystems.com',
        'partners.dev.silkysystems.com',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isFromAllowedDomain($request)) {
            return response()->json([
                "status"  => false,
                "message" => "Forbidden",
                "data"    => null
            ], 403);
        }

        return $next($request);
    }

    /**
     * Check if the request came from either:
     * 1. Your own ERP domain
     * 2. Approved partner domain
     */
    protected function isFromAllowedDomain(Request $request): bool
    {
        $origin = $request->headers->get('Origin');
        $referer = $request->headers->get('Referer');

        // Prefer Origin first
        $header = $origin ?: $referer;

        // If no header → allow self-domain/internal calls ONLY
        if (! $header) {
            return $this->isSelfDomain($request);
        }

        $parts = parse_url($header);

        if (! $parts || ! isset($parts['scheme'], $parts['host'])) {
            return false;
        }

        // Only allow HTTPS
        if (strtolower($parts['scheme']) !== 'https') {
            return false;
        }

        // Allow self domain
        if ($this->isSelfHost($request, $parts['host'])) {
            return true;
        }

        // Allow trusted partner domains
        return in_array(strtolower($parts['host']), $this->allowedExternalHosts, true);
    }

    /**
     * Check if host matches your own ERP domain.
     */
    protected function isSelfHost(Request $request, string $headerHost): bool
    {
        $selfHost = strtolower($request->getHost()); // erp.silkysystems.com
        return strtolower($headerHost) === $selfHost;
    }

    /**
     * If Origin/Referer is missing completely,
     * allow request ONLY if it is self-domain.
     */
    protected function isSelfDomain(Request $request): bool
    {
        return $request->getHost() === parse_url(config('app.url'), PHP_URL_HOST);
    }
}
