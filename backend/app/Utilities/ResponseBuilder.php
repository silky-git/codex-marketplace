<?php

namespace App\Utilities;

use Carbon\Carbon;
use MarcinOrlowski\ResponseBuilder\ResponseBuilder AS RB;

class ResponseBuilder extends RB
{
    protected function buildResponse(
        bool $success,
        int $api_code,
        $msg_or_api_code,
        array $placeholders = null,
        $data = null,
        array $debug_data = null
    ): array {
        // tell ResponseBuilder to do all the heavy lifting first
        $response = parent::buildResponse($success, $api_code, $msg_or_api_code, $placeholders, $data, $debug_data);

        // then do all the tweaks you need
        $date = Carbon::now()->setTimezone(env("APP_TIMEZONE","Asia/Riyadh"));
        $response['timestamp'] = $date->timestamp;
        $response['timezone'] = $date->tzName;
        unset($response['locale']);

        // finally, return what $response holds
        return $response;
    }
}
