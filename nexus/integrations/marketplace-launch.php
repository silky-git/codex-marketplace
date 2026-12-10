<?php
declare(strict_types=1);

/**
 * Server-side PHP 8.1+ helper. Call only from the host portal's authenticated
 * POST route, after CSRF validation. Derive the identity from that session.
 * The backend selects the key for this user's company. Never accept a company
 * key, identity or target URL from the submitted form.
 */
function silkyNexusLaunch(string $nexusOrigin, string $orgServiceKey, string $signedInEmail): never
{
    $origin = rtrim($nexusOrigin, '/');
    $url = parse_url($origin);
    if (($url['scheme'] ?? '') !== 'https' || !isset($url['host']) || isset($url['user']) || isset($url['pass']) || isset($url['query']) || isset($url['fragment']) || !empty($url['path'])) {
        throw new InvalidArgumentException('Expected a configured HTTPS Nexus origin.');
    }
    $curl = curl_init($origin . '/api/v1/launch-tickets');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $orgServiceKey, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode(['email' => $signedInEmail], JSON_THROW_ON_ERROR),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 10,
    ]);
    $raw = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);
    if ($status !== 200 || !is_string($raw)) {
        throw new RuntimeException('Nexus could not map this marketplace account.');
    }
    $data = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    if (($data['form_action'] ?? '') !== $origin . '/session/launch' || !preg_match('/^[A-Za-z0-9_-]{43}$/D', $data['ticket'] ?? '')) {
        throw new RuntimeException('Unexpected launch response.');
    }
    $attr = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $nonce = base64_encode(random_bytes(24));
    header('Cache-Control: no-store');
    header('Referrer-Policy: strict-origin');
    header("Content-Security-Policy: default-src 'none'; script-src 'nonce-" . $nonce . "'; form-action " . $origin . "; frame-ancestors 'none'; base-uri 'none'");
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><meta charset="utf-8"><title>Silky Nexus</title><form id="launch" method="post" action="' . $attr($data['form_action']) . '"><input type="hidden" name="ticket" value="' . $attr($data['ticket']) . '"><button>Open Silky Nexus</button></form><script nonce="' . $attr($nonce) . '">document.getElementById("launch").submit()</script>';
    exit;
}

