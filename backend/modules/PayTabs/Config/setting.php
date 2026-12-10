<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Fallback
    |--------------------------------------------------------------------------
    |
    | Define fallback settings to be used in case the default is null
    |
    | Sample:
    |   "currency" => "USD",
    |
    */
    'fallback' => [
        'pay-tabs' => [
            "profile_id" => env('PAYTABS_PROFILE_ID', '23344'),
            "server_key" => env('PAYTABS_SERVER_KEY', 'Z2Y5ZjYyZjYtZjY5ZS00ZjQ2LWIyZjktZjY5ZjYyZjYyZjYy'),
            "currency" => env('PAYTABS_CURRENCY', 'SAR'),
        ],
    ],

];
