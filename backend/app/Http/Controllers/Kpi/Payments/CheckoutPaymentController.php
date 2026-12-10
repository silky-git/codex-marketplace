<?php

namespace App\Http\Controllers\Kpi\Payments;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Banking\Transaction;

class CheckoutPaymentController extends Controller
{
    /**
     * POST /api/checkout/payment
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'integer', 'exists:transactions,id'],
            'payment_method' => ['required', 'string'], // hyperpay, bank_transfer, cod
            'reference' => ['nullable', 'string'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        /** @var Transaction $transaction */
        $transaction = Transaction::findOrFail($data['transaction_id']);

        // Save payment method
        $transaction->payment_method = $data['payment_method'];
        $transaction->reference = $data['reference'] ?? null;

        $transaction->save();

        /**
         * Handle Bank Transfer proof
         * Uses existing Media trait on Transaction model
         */
        if ($request->hasFile('payment_proof')) {
            $transaction->addMediaFromRequest('payment_proof')
                ->toMediaCollection('attachment');
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment information submitted successfully',
        ]);
    }
}