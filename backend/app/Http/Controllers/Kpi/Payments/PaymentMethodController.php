<?php

namespace App\Http\Controllers\Kpi\Payments;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodSetting;
use Illuminate\Support\Facades\DB;

class PaymentMethodController extends Controller
{
    /**
     * List all payment methods (for tabs)
     * GET /admin/settings/payments/methods
     */
    public function index()
    {
        $methods = PaymentMethod::with('settings')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $methods,
        ]);
    }

    /**
     * Show single payment method settings
     * GET /admin/settings/payments/methods/{code}
     */
    public function show(string $code)
    {
        $method = PaymentMethod::where('code', $code)
            ->with('settings')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $method,
        ]);
    }

    /**
     * Update payment method settings
     * PUT /admin/settings/payments/methods/{code}
     */
    public function update(Request $request, string $code)
    {
        $method = PaymentMethod::where('code', $code)->firstOrFail();

        // Flatten settings for validation
        $request->merge($request->input('settings', []));

        $rules = $this->validationRules($method->code);
        $data  = $request->validate($rules);

        DB::transaction(function () use ($method, $data) {

            // Update payment method
            $method->update([
                'enabled' => $data['enabled'],
            ]);

            // Build settings JSON
            $settings = match ($method->code) {
                'hyperpay' => [
                    'mode'            => $data['mode'],
                    'key'             => $data['key'],
                    'token'           => $data['token'],
                    'transaction_fee' => $data['transaction_fee'] ?? 0,
                ],

                'bank_transfer' => [
                    'bank_accounts' => $data['bank_accounts'],
                ],

                'cash_on_delivery' => [],

                default => [],
            };

            PaymentMethodSetting::updateOrCreate(
                ['payment_method_id' => $method->id],
                ['settings' => $settings]
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment method updated successfully',
        ]);
    }

    /**
     * Validation rules per payment method
     */
    protected function validationRules(string $code): array
    {
        $base = [
            'enabled' => ['required', 'boolean'],
        ];

        return match ($code) {

            // ONLINE → Hyperpay
            'hyperpay' => array_merge($base, [
                'mode' => ['required', Rule::in(['sandbox', 'production'])],
                'key' => ['required', 'string'],
                'token' => ['required', 'string'],
                'transaction_fee' => ['nullable', 'numeric', 'min:0'],
            ]),

            // OFFLINE → Bank Transfer
            'bank_transfer' => array_merge($base, [
                'bank_accounts' => ['required', 'string'],
            ]),

            // Cash on Delivery
            'cash_on_delivery' => $base,

            default => $base,
        };
    }
}