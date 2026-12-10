<?php

namespace Modules\Zatca\Actions;

use Illuminate\Support\Facades\Log;
use Modules\Zatca\Helpers\ConfigHelper;

class PostRequestAction
{
    /**
     * handle sending the request to zatca portal.
     *
     * @param  string   $route
     * @param  array    $data
     * @param  array    $headers
     * @param  string   $USERPWD
     * @param  string   $method default is POST
     * @return array
     */
    public function handle(string $route, array $data, array $headers, string $USERPWD, $method = "POST"): array
    {
        $portal = ConfigHelper::portal();

        $ch     = curl_init($portal . $route);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        if (strlen($USERPWD)) {
            curl_setopt($ch, CURLOPT_USERPWD,  $USERPWD);
        }

        if (in_array($method, ['PUT', 'POST'])) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        }

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // execute!
        $response = curl_exec($ch);

        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $response = json_decode($response, true);

        // close the connection, release resources used
        curl_close($ch);


        //REPORT RESPONSE IN LOG  INFO

        Log::info('*************  ZATCA RESPONSE START HERE *************');

        Log::info('ZATCA RESPONSE HTTP CODE: ' . $httpcode);
        Log::info('ZATCA RESPONSE: ', ["response" => $response]);

        Log::info('*************  ZATCA RESPONSE END HERE *************');

        $debug = [
            'http_code' => $httpcode,
            'response' => $response,
            'data' => $data,
            'route' => $route,
            'headers' => $headers,
            'userpwd' => $USERPWD,
        ];

        //save $response in storage .txt file
        $file = storage_path('logs/zatca_log.txt');
        file_put_contents($file, json_encode($debug));

        //save $data in storage .txt file
        $file = storage_path('logs/zatca_response.txt');
        file_put_contents($file, json_encode($data));





        return (new HandleResponseAction)->handle($httpcode, $response);
    }
}
