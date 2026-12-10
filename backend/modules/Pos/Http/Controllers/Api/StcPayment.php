<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\File;

class StcPayment extends ApiController
{

    protected $baseUrl = "https://sandbox.b2b.stcpay.com.sa";  // sandbox url


    public function __construct()
    {
        if (request()->getHttpHost() == "erp.silkysystems.com") {
            $this->baseUrl = "https://b2b.stcpay.com.sa"; // production url
        }
    }

    /**
     * param Request $request
     * @return Response
     */
    public function autherize(Request $request)
    {
        try {

            $client = new Client($this->certificates());

            $response = $client->post($this->baseUrl . '/B2B.DirectPayment.WebApi/DirectPayment/V4/DirectPaymentAuthorize', [
                'headers' => $this->getHeaders(),
                'json' => $request->all(),
            ]);

            // Get the status code of the response
            $statusCode = $response->getStatusCode();

            $body = $response->getBody();

            $response = json_decode($body, true);

            // Inspect the response from the API
            if ($statusCode == 200) {
                return response()->json($response);
            } else {
                $errorMessage = json_decode($response)->error;

                return response()->json([
                    'status' => $statusCode,
                    'message' => $errorMessage
                ]);
            }
        } catch (Exception $e) {
            // Display the error message
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    /**
     * param Request $request
     * @return Response
     */
    public function confirm(Request $request)
    {
        try {

            $client = new Client($this->certificates());

            $response = $client->post($this->baseUrl . '/B2B.DirectPayment.WebApi/DirectPayment/V4/DirectPaymentConfirm', [
                'headers' => $this->getHeaders(),
                'json' => $request->all(),
            ]);

            // Get the status code of the response
            $statusCode = $response->getStatusCode();

            $body = $response->getBody();

            $response = json_decode($body, true);

            // Inspect the response from the API
            if ($statusCode == 200) {
                return response()->json($response);
            } else {
                $errorMessage = json_decode($response)->error;

                return response()->json([
                    'status' => $statusCode,
                    'message' => $errorMessage
                ]);
            }
        } catch (Exception $e) {
            // Display the error message
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    /**
     * get certificates
     * @return Array
     */
    public function certificates()
    {
        $pemFile = public_path('files/stcpay/ca-ertificates.pem');
        $passphrase = 'silkysys';

        $pfxFile = storage_path('stcpay/stage/certificate.pfx');
        $host = str_replace('https://', '', $this->baseUrl);

        if (request()->getHttpHost() == "erp.silkysystems.com") {
            $pfxFile = storage_path('stcpay/production/certificate.pfx');
        }

        if (!File::exists($pfxFile)) {
            return throw new Exception('Certificate file not found');
        }



        $certificates = [
            "verify" => false, // "D:\projects\stc\ca-ertificates.pem
            'base_uri' => $host,
            'cert'     => $pfxFile,
            'curl'     => [
                CURLOPT_SSLCERTTYPE => 'P12',
                CURLOPT_SSL_VERIFYHOST => false, // Disables SSL/TLS hostname verification
                CURLOPT_SSL_VERIFYPEER => false,
            ]
        ];

        return $certificates;
    }

    /**
     * get headers
     * @return Array
     */
    public function getHeaders()
    {
        $host = str_replace('https://', '', $this->baseUrl);

        $headers = [
            'X-ClientCode' => setting('pos.general.clientcode'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'host' => $host,
        ];

        //remove https from baseURl

        return $headers;
    }
}
