<?php

namespace Modules\Pos\Http\Controllers;

use App\Traits\Modules;
use App\Abstracts\Http\Controller;

class Payments extends Controller
{
    use Modules;

    public function __construct()
    {
        // $this->middleware('permission:read-common-items')->only('index');
    }

    public function index()
    {
        $payments = json_decode(setting('offline-payments.methods'));

        return response()->json([
            'data' => $payments,
            'message' => "",
            'error' => false,
            'success' => true
        ]);
    }
}
