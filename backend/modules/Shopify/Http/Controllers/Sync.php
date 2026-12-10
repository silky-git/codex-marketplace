<?php

namespace Modules\Shopify\Http\Controllers;

use App\Abstracts\Http\Controller;
use Date;
use Cache;
use Modules\Shopify\Traits\Remote;
use Illuminate\Http\Response;

class Sync extends Controller
{
    use Remote;

        /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-shopify-settings')->only(['create', 'store', 'duplicate', 'import']);
        $this->middleware('permission:read-shopify-settings')->only(['index', 'show', 'edit', 'export']);
        $this->middleware('permission:update-shopify-settings')->only(['update', 'enable', 'disable']);
        $this->middleware('permission:delete-shopify-settings')->only('destroy');
    }

    public function count()
    {
        $all = true;

        $response = $this->getProducts();
        $products = 0;

        if ($response) {
            $products = count($response);
        }

        $response = $this->getCustomers();
        $customers = 0;

        if ($response) {
            $customers = count($response);
        }

        $html = view('shopify::partial.sync', compact('all', 'customers', 'products'))->render();

        $json = [
            'errors' => false,
            'success' => true,
            'count' => $customers + $products,
            'html' => $html
        ];

        return response()->json($json);
    }

    public function sync()
    {
        $page = 1;
        $customers = $products = $orders = $steps = [];

        do {
            $results = $this->getCustomers('findAll', ['page' => $page]);

            if (!empty($results)) {
                foreach ($results as $result) {
                    $id = $result['id'] * -1;
                    $customers[$id] = $result;

                    $steps[] = [
                        'text' => trans('shopify::general.sync_text', ['type' => trans('shopify::general.types.customer'), 'value' => $result['first_name'] . ' ' . $result['last_name']]),
                        'url'  => url('shopify/customers/sync/' . $id)
                    ];
                }
            }

            $page++;
        } while (!empty($results));

        // Set shopify customers
        session(['shopify_customers' => $customers]);
        Cache::put('shopify_customers', $customers, Date::now()->addHour(6));

        // Start Product Steps
        $page = 1;

        do {
            $results = $this->getProducts();

            if (!empty($results)) {
                foreach ($results as $result) {
                    $products[$result['handle']] = $result;

                    $steps[] = [
                        'text' => trans('shopify::general.sync_text', ['type' => trans('shopify::general.types.product'), 'value' => $result['handle']]),
                        'url'  => url('shopify/products/sync/' . $result['handle'])
                    ];
                }
            }
            $page++;
        } while (!empty($results));

        // Set shopify products
        session(['shopify_products' => $products]);
        Cache::put('shopify_products', $products, Date::now()->addHour(6));

        // Start Order Steps
        $page = 1;

        do {
            $results = $this->getOrders();

            if (!empty($results)) {
                foreach ($results as $result) {
                    $orders[$result['order_number']] = $result;

                    $order_steps[] = [
                        'text' => trans('shopify::general.sync_text', ['type' => trans('shopify::general.types.order'), 'value' => $result['name']]),
                        'url'  => url('shopify/orders/sync/' . $result['order_number'])
                    ];
                }
            }
            $page++;
        } while (!empty($results));

        krsort($orders);
        krsort($order_steps);
        sort($order_steps);

        foreach ($order_steps as $order_step) {
            $steps[] = $order_step;
        }

        // Set shopify orders
        session(['shopify_orders' => $orders]);
        Cache::put('shopify_orders', $orders, Date::now()->addHour(6));

        $json = [
            'errors' => false,
            'success' => true,
            'count' => count($customers),
            'step' => $steps,
        ];

        return response()->json($json);
    }
}
