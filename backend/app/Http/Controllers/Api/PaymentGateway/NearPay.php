<?php

namespace App\Http\Controllers\Api\PaymentGateway;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Abstracts\Http\ApiController;
use Illuminate\Support\Facades\Storage;

class NearPay extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function configure(Request $request)
    {
        $terminal_id = $request->terminal_id ?? env("TERMINAL_ID", "0200012300000122");  // its coming from the request else default value

        $path = storage_path("pos_key.pem");

        if (!File::exists($path)) {
            return $this->respondWithError("Key File not found", 404);
        }

        $key = file_get_contents($path);

        // TODO: need handle payload dynamically
        $payload = [
            "data" => [
                "terminal_id" =>  $terminal_id, // get this number from mada
                "client_uuid" => config("nearpay.client_uuid"), // provided by nearpay
                "ops" =>  config("nearpay.ops"),
                // "api_key" => config("nearpay.api_key"), //api key
            ]
        ];

        $jwt = JWT::encode($payload, $key, 'RS256');

        return $this->respond($jwt, __("Successfully retrieved data!"));
    }
}
