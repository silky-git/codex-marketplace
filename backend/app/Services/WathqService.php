<?php

namespace App\Services;

use App\Exceptions\Common\WatheqCrException;
use GuzzleHttp\Client;

class WathqService
{
    public function validateCrNumberAndExpiryDate($crData)
    {
        if (env('VALIDATE_WATHQ', false)) {
            try {
                $url = "https://api.wathq.sa/commercial-registration/info/{$crData['cr_name']}?language=en";
                $headers = [
                    'accept: application/json',
                    'apiKey: ' . env('WATHQ_API_KEY'),
                ];

                // Build full curl command for logging
                $curlCommand = sprintf(
                    'curl -X GET "%s" -H "accept: application/json" -H "apiKey: %s"',
                    $url,
                    env('WATHQ_API_KEY')
                );

                $curl = curl_init($url);
                curl_setopt_array($curl, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER     => $headers,
                    CURLOPT_TIMEOUT        => 30,
                ]);

                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);

                $data = json_decode($response, true);

                // Any non-200 goes to catch with API response message
                if ($httpCode !== 200) {
                    $message = $data['message'] ?? 'Wathq API request failed';
                    throw new WatheqCrException($message);
                }

                // Validate expiry only when response is OK
                if (!isset($data['crNationalNumber']) || $data['crNationalNumber'] != $crData['cr_name']) {
                    throw new WatheqCrException();
                }

                return true;
            } catch (\Exception $e) {
                throw new WatheqCrException($e->getMessage());
            }
        }
        return true;
    }
}
