<?php

namespace Modules\Zatca\Actions;

use Modules\Zatca\Exceptions\ZatcaResponseException;  // Import custom exception
use Illuminate\Support\Facades\Log;

class HandleResponseAction
{
    /**
     * Handle the response of ZATCA portal.
     *
     * @param  mixed $httpcode
     * @param  mixed $response
     * @return array
     * @throws ZatcaResponseException
     */
    public function handle($httpcode, $response): array
    {
        Log::info("HandleResponseAction:handle:response", [$response]);

        if ((int)$httpcode === 200 || (int)$httpcode === 202 || (int)$httpcode === 201) {
            return $response;
        } else if ((int)$httpcode === 401) {
            throw new ZatcaResponseException('Unauthorized ZATCA settings!', $response);
        } else {
            if (is_array($response) && array_key_exists('code', $response)) {
                throw new ZatcaResponseException($response['message'], $response);
            } else if (is_array($response) && array_key_exists('errors', $response)) {
                throw new ZatcaResponseException($response['errors'][0]['message'] ?? 'Unhandled ZATCA error exception!', $response);
            } else if (is_array($response) && array_key_exists('validationResults', $response)) {
                if (count($response['validationResults']['errorMessages']) > 0) {
                    throw new ZatcaResponseException($response['validationResults']['errorMessages'][0]['message'], $response);
                }
                throw new ZatcaResponseException('Unhandled validation rules exception!', $response);
            } else {
                throw new ZatcaResponseException('Unhandled ZATCA error exception!', $response);
            }
        }
    }
}
