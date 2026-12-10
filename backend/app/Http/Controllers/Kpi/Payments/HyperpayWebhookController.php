<?php

namespace App\Http\Controllers\Kpi\Payments;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use App\Models\Banking\Transaction;

class HyperpayWebhookController extends Controller
{
    /**
     * POST /api/payments/hyperpay/callback
     */
    public function handle(Request $request)
    {
        $payload = $request->all();

        /**
         * Hyperpay usually sends merchantTransactionId
         * Adjust if your integration differs
         */
        $reference = data_get($payload, 'merchantTransactionId');

        if (!$reference) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction reference missing',
            ], 422);
        }

        /** @var Transaction $transaction */
        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        // Save gateway info
        $transaction->payment_method = 'hyperpay';
        $transaction->payment_provider = 'hyperpay';

        /**
         * mada_callback column already exists
         * Store full response (string or JSON)
         */
        $transaction->mada_callback = json_encode($payload);

        $transaction->save();

        return response()->json([
            'success' => true,
        ]);
    }
}