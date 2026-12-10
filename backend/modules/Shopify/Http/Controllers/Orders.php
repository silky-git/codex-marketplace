<?php

namespace Modules\Shopify\Http\Controllers;

use App\Abstracts\Http\Controller;
use Date;
use Cache;
use Modules\Shopify\Jobs\SyncDocument;
use Modules\Shopify\Traits\Remote;

class Orders extends Controller
{
    use Remote;

    /**
     * Instantiate a new controller instance.
    */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-sales-invoices')->only(['create', 'store', 'duplicate', 'import']);
        $this->middleware('permission:read-sales-invoices')->only(['index', 'show', 'edit', 'export', 'count']);
        $this->middleware('permission:update-sales-invoices')->only(['update', 'enable', 'disable']);
        $this->middleware('permission:delete-sales-invoices')->only('destroy');
    }

    public function count()
    {
        $type = trans('shopify::general.types.orders');

        $response = $this->fetchUnlimitedData('Order', ['status' => 'closed']);

        if (is_string($response)) {
            flash($response)->error()->important();
            
            return response()->json(['errors' => true, 'success' => false,]);
        }

        $total = 0;

        if ($response) {
            $total = count($response);
        }

        $json = [
            'errors' => ($response) ? false : true,
            'success' => ($response) ? true : false,
            'count' => $total,
            'title' => trans('shopify::general.total', ['type' => $type, 'count' => $total])
        ];

        return response()->json($json);
    }

    public function sync()
    {
        $orders = $steps = [];
        $orders = $this->fetchUnlimitedData('Order', ['status' => 'closed']);

        if (!empty($orders)) {
            foreach ($orders as $index => $order) {
                $steps[] = [
                    'text' => trans('shopify::general.sync_text', [
                        'type' => trans_choice('shopify::general.types.order', 1),
                        'value' => $order['name']
                    ]),
                    'url'  => route('shopify.orders.store', $index)
                ];
            }
        }

        // Set shopify orders
        session(['shopify_orders' => $orders]);
        Cache::put('shopify_orders', $orders, Date::now()->addHour(6));

        $json = [
            'errors' => false,
            'success' => true,
            'count' => count($orders),
            'steps' => $steps,
        ];

        return response()->json($json);
    }

    public function store($order_number)
    {
        $orders = Cache::get('shopify_orders');

        if (empty($orders)) {
            $orders = session('shopify_orders');
        }

        $response = $this->ajaxDispatch(new SyncDocument($orders[$order_number]));

        $last_order = array_key_last($orders);

        if ($last_order == $order_number) {
            $response['finished'] = trans('shopify::general.finished', ['type' => trans('shopify::general.types.orders')]);

            $timestamp = Date::now()->toRfc3339String();

            setting()->set('shopify.order_last_check', $timestamp);
            setting()->save();
        }

        return response()->json($response);
    }
}
