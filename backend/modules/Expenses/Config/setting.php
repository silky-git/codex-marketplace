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
        'expenses' => [
            'expense_claim' => [
                'number_prefix' => env('SETTING_FALLBACK_EXPENSES_EXPENSE_CLAIM_NUMBER_PREFIX', 'EC-'),
                'number_digit'  => env('SETTING_FALLBACK_EXPENSES_EXPENSE_CLAIM_NUMBER_DIGIT', '5'),
                'number_next'   => env('SETTING_FALLBACK_EXPENSES_EXPENSE_CLAIM_NUMBER_NEXT', '1'),
            ],
        ],
    ],

];
