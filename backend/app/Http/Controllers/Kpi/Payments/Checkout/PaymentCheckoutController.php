<?php

namespace App\Http\Controllers\Kpi\Payments\Checkout;

use App\Abstracts\Http\Controller;
use App\Models\PaymentMethod;

class PaymentCheckoutController extends Controller
{
    /**
     * GET /api/payment-methods
     * List enabled payment methods for checkout
     */
    public function enabledMethods()
    {
        $methods = PaymentMethod::where('enabled', true)
            ->with('settings')
            ->orderBy('id')
            ->get()
            ->map(function ($method) {
                return [
                    'code' => $method->code,
                    'name' => $method->name,
                    'settings' => $method->settings?->settings ?? [],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $methods,
        ]);
    }
}