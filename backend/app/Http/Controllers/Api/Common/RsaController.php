<?php

namespace App\Http\Controllers\Api\Common;

use App\Abstracts\Http\ApiController;
use Elastic\Elasticsearch\Endpoints\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * @Rsa Algorithim management
 *
 * APIs for managing Rsa Algorithem For Encryption And Decryption
 */
class RsaController extends ApiController
{
    public function rsaEncrypt(Request $request)
    {
        try {
            return response()->json([
                'success' => 'true',
                'value' => rsaEncrypt($request['value']),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => 'false',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function rsaDecrypt(Request $request)
    {
        try {
            return response()->json([
                'success' => 'true',
                'value' => rsaDecrypt($request['value']),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => 'false',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPublicEncryptionKey()
    {
        try {
            $publicKey = file_get_contents(storage_path(env('PUBLIC_KEY_PATH')));
            return response()->json([
                'success' => 'true',
                'data' => [
                    'key' => $publicKey,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => 'false',
                'error' => $e->getMessage(),
            ], $e->getCode() ?? 400);
        }
    }
}
