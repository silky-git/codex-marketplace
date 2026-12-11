<?php

return [
    'inboxes' => json_decode(env('NEXUS_EVENT_COMPANIES', '{}'), true) ?: [],
    'origin' => env('NEXUS_ORIGIN'),
    // Keys are scoped to a single Nexus organization and the sso permission.
    'company_keys' => json_decode(env('NEXUS_COMPANY_KEYS', '{}'), true) ?: [],
];
