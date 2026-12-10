<?php

namespace Modules\Shopify\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use App\Utilities\Date;
use Illuminate\Support\Facades\Cache;
use Modules\Shopify\Jobs\CreateCustomer;
use Modules\Shopify\Jobs\UpdateCustomer;
use Modules\Shopify\Traits\Remote;

class Customers extends Controller
{
    use Remote;

    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-sales-customers')->only(['create', 'store', 'duplicate', 'import']);
        $this->middleware('permission:read-sales-customers')->only(['index', 'show', 'edit', 'export', 'count']);
        $this->middleware('permission:update-sales-customers')->only(['update', 'enable', 'disable']);
        $this->middleware('permission:delete-sales-customers')->only('destroy');
    }

    public function count()
    {
        $type = trans('shopify::general.types.customers');

        $response = $this->fetchUnlimitedData('Customer');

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
        $customers = $steps = [];
        $customers = $this->fetchUnlimitedData('Customer');

        if (!empty($customers)) {
            foreach ($customers as $index => $customer) {
                $steps[] = [
                    'text' => trans('shopify::general.sync_text', [
                        'type' => trans_choice('shopify::general.types.customers', 1),
                        'value' => $customer['first_name'] . ' ' .$customer['last_name']
                    ]),
                    'url'  => route('shopify.customers.store', $index)
                ];
            }
        }

        // Set shopify customers
        session(['shopify_customers' => $customers]);
        Cache::put('shopify_customers', $customers, Date::now()->addHour(6));

        $json = [
            'errors' => false,
            'success' => true,
            'count' => count($customers),
            'steps' => $steps,
        ];

        return response()->json($json);
    }

    public function store($id)
    {
        $customers = Cache::get('shopify_customers');

        if (empty($customers)) {
            $customers = session('shopify_customers');
        }

        $base_customer = Contact::where('name', $customers[$id]['first_name'] . ' ' . $customers[$id]['last_name'])->first();

        if (!empty($base_customer)) {
            $response = $this->dispatch(new UpdateCustomer($base_customer, $customers[$id]));
        } else {
            $response = $this->dispatch(new CreateCustomer($customers[$id]));
        }

        $json = [
            'errors' => false,
            'success' => true,
        ];

        $last_customer = array_key_last($customers);

        if ($last_customer == $id) {
            $json['finished'] = trans('shopify::general.finished', ['type' => trans('shopify::general.types.customers')]);

            $timestamp = Date::now()->toRfc3339String();

            setting()->set('shopify.customer_last_check', $timestamp);
            setting()->save();
        }

        return response()->json($json);
    }
}
