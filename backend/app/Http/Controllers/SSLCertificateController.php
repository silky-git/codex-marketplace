<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Exception;
class SSLCertificateController extends Controller
{
    public function getPublicKey()
    {
        try {
            // URL of the server
            $serverUrl = request()->getHttpHost() === "erp.silkysystems.com" ? 'https://erp.silkysystems.com' : 'https://acc.stage.silkysystems.com';
    
            // Fetch SSL certificate
            $context = stream_context_create(["ssl" => ["capture_peer_cert" => true]]);
            $socket = stream_socket_client("ssl://" . parse_url($serverUrl, PHP_URL_HOST) . ":443", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $context);
    
            if (!$socket) {
                throw new Exception("Failed to connect to server: $errstr ($errno)");
            }
    
            $sslCertificate = stream_context_get_params($socket)['options']['ssl']['peer_certificate'];
            fclose($socket);
    
            if (!$sslCertificate) {
                throw new Exception("Failed to retrieve SSL certificate");
            }
    
            // Extract public key
            $publicKey = openssl_pkey_get_public($sslCertificate);
    
            if (!$publicKey) {
                throw new Exception("Failed to extract public key from SSL certificate");
            }
    
            $keyDetails = openssl_pkey_get_details($publicKey);
            $publicKeyString = $keyDetails['key'];
    
            // Return the public key string or use it as needed
            return response()->json([
                'success' => true,
                'error' => false,
                'data' => $publicKeyString,
                'message' => 'Key fetched successfully from ' . $serverUrl,
            ]);
        } catch (Exception $e) {
            // Handle exceptions
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
}    
