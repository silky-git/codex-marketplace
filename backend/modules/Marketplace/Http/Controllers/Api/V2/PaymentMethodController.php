<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    /**
     * List all payment methods
     */
    public function index()
    {
        $methods = PaymentMethod::with('settings')
            ->where('enabled', 1)
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $methods,
        ]);
    }

    
}