<?php

namespace Modules\Shopify\Console;

use App\Models\Module\Module;
use App\Models\Common\Contact;
use App\Traits\Jobs;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Shopify\Traits\Remote;
use Modules\Shopify\Jobs\SyncDocument;
use Modules\Shopify\Jobs\CreateCustomer;
use Modules\Shopify\Jobs\SyncProducts;
use Modules\Shopify\Jobs\UpdateCustomer;

class Shopify extends Command
{
    use Remote, Jobs;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync with Shopify';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $company_ids = Module::allCompanies()
            ->alias('shopify')
            ->enabled()
            ->pluck('company_id');

        foreach ($company_ids as $company_id) {
            company($company_id)->makeCurrent();

            if (setting('shopify.sync') == 0) {
                continue;
            }

            if (setting('shopify.customer_last_check')) {
                $this->syncCustomers();
            }

            if (setting('shopify.product_last_check')) {
                $this->syncProducts();
            }

            if (setting('shopify.order_last_check')) {
                $this->syncOrders();
            }
        }
    }

    protected function syncCustomers()
    {
        $customers = $this->fetchUnlimitedData('Customer', ['created_at_min' => setting('shopify.customer_last_check')]);

        foreach ($customers as $customer) {
            if (!in_array($customer['first_name'], $customer)) {
                continue;
            }

            try {
                $item = Contact::where('name', $customer['first_name'] . ' ' . $customer['last_name'])->first();

                if (!empty($item)) {
                    $this->dispatch(new UpdateCustomer($item, $customer));
                } else {
                    $this->dispatch(new CreateCustomer($customer));
                }
            } catch (\Exception $e) {
                $this->logError($e);
            }
        }
    }

    protected function syncProducts()
    {
        $products = $this->fetchUnlimitedData('Product', ['status' => 'active', 'created_at_min' => setting('shopify.product_last_check')]);

        foreach ($products as $product) {
            if (!in_array($product['title'], $product)) {
                continue;
            }

            try {
                $this->dispatch(new SyncProducts($product));
            } catch (\Exception $e) {
                $this->logError($e);
            }
        }
    }

    protected function syncOrders()
    {
        $orders = $this->fetchUnlimitedData('Order', ['status' => 'closed', 'created_at_min' => setting('shopify.order_last_check')]);

        foreach ($orders as $order) {
            if (!in_array($order['order_number'], $order)) {
                continue;
            }

            try {
                $this->dispatch(new SyncDocument($order));
            } catch (\Exception $e) {
                $this->logError($e);
            }
        }
    }

    protected function logError($e)
    {
        Log::error(
            'Shopify Integration::: Exception:' . basename($e->getFile()) . ':' . $e->getLine() . ' - '
            . $e->getCode() . ': ' . $e->getMessage()
        );
    }
}
