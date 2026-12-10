<?php

namespace Modules\Shopify\Http\Controllers;

use App\Abstracts\Http\Controller;
use Date;
use Cache;
use Modules\Shopify\Traits\Remote;
use Modules\Shopify\Jobs\SyncProducts;

class Products extends Controller
{
    use Remote;

    /**
     * Instantiate a new controller instance.
    */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-common-items')->only(['create', 'store', 'duplicate', 'import']);
        $this->middleware('permission:read-common-items')->only(['index', 'show', 'edit', 'export', 'count']);
        $this->middleware('permission:update-common-items')->only(['update', 'enable', 'disable']);
        $this->middleware('permission:delete-common-items')->only('destroy');
    }

    public function count()
    {
        $type = trans('shopify::general.types.products');

        $response = $this->fetchUnlimitedData('Product', ['status' => 'active']);

        if (is_string($response)) {
            flash($response)->error()->important();
            
            return response()->json(['errors' => true, 'success' => false,]);
        }

        $total = 0;

        if ($response) {
            $total = count($response);
        }

        $json = [
            'errors' => false,
            'success' => true,
            'count' => $total,
            'title' => trans('shopify::general.total', ['type' => $type, 'count' => $total])
        ];

        return response()->json($json);
    }

    public function sync()
    {
        $products = $steps = [];
        $products = $this->fetchUnlimitedData('Product', ['status' => 'active']);

        if (!empty($products)) {
            foreach ($products as $index => $product) {
                $steps[] = [
                    'text' => trans('shopify::general.sync_text', [
                        'type' => trans_choice('shopify::general.types.product', 1),
                        'value' => $product['title']
                    ]),
                    'url'  => route('shopify.products.store', $index)
                ];
            }
        }

        // Set shopify products
        session(['shopify_products' => $products]);
        Cache::put('shopify_products', $products, Date::now()->addHour(6));

        $json = [
            'errors' => false,
            'success' => true,
            'count' => count($products),
            'steps' => $steps,
        ];

        return response()->json($json);
    }

    public function store($handle)
    {
        $products = Cache::get('shopify_products');

        if (empty($products)) {
            $products = session('shopify_products');
        }

        $response = $this->ajaxDispatch(new SyncProducts($products[$handle]));

        $last_product = array_key_last($products);

        if ($last_product == $handle) {
            $response['finished'] = trans('shopify::general.finished', ['type' => trans('shopify::general.types.products')]);

            $timestamp = Date::now()->toRfc3339String();

            setting()->set('shopify.product_last_check', $timestamp);
            setting()->save();
        }

        return response()->json($response);
    }
}
