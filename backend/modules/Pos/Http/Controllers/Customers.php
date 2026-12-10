<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use Modules\Pos\Models\Order;

class Customers extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read-sales-customers')->only('index');
    }

    public function index()
    {
        $items = Contact::where('type', 'customer')
            ->collect();

        return response()->json($items);
    }

    /**
     * Get Customer total orders count and amount 
     * @param int customerId
     * 
     */
    public function getTotalOrders($customerId)
    {
        $orders = Order::where('contact_id', $customerId)
            ->selectRaw('COUNT(*) as total_orders, SUM(amount) as total_orders_amount')
            ->first();

        return response()->json([
            'total_orders' => $orders->total_orders,
            'total_orders_amount' => round($orders->total_orders_amount, 2),
        ]);
    }
}
