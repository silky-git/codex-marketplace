<?php

namespace App\Http\Controllers\Api\Hub\V2\Settings;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Bill extends Controller
{
    public function show(): JsonResponse
    {
        return $this->successResponses([
            'settings' => [
                'number_prefix' => setting('bill.number_prefix', 'BILL-'),
                'number_next'   => setting('bill.number_next', '1'),
                'payment_terms' => setting('bill.payment_terms', '30'),
            ]
        ], 'Bill settings retrieved.');
    }

    public function update(Request $request): JsonResponse
{
    foreach ($request->only(['number_prefix', 'number_next', 'payment_terms']) as $key => $value) {
        setting(['bill.' . $key => $value]);
    }
    setting()->save();

    return $this->successResponses([
        'settings' => [
            'number_prefix' => setting('bill.number_prefix'),
            'number_next'   => setting('bill.number_next'),
            'payment_terms' => setting('bill.payment_terms'),
        ]
    ], 'Bill settings updated.');
}
}
