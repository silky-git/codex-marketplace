<?php

namespace Modules\Salla\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Setting\Setting as Request;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Setting\CreateTax;
use App\Models\Document\Document;
use Modules\Inventory\Jobs\Items\CreateItem;
use App\Models\Setting\Category;
use App\Models\Setting\Tax;
use Illuminate\Support\Facades\DB;
use Exception;
use Modules\Salla\Models\SallaAccounting;
use Modules\Inventory\Models\Warehouse;
use Modules\Salla\Models\SallaAccountingItems;

class Settings extends SallaController
{

    public $redirect_route = '';

    public $skip_keys = ['company_id', '_method', '_token', '_prefix'];

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit()
    {
        $sallaAccounting = SallaAccounting::where('company_id', company_id())->first();

        return view('salla::settings.edit', compact('sallaAccounting'));
    }

    /**
     * List salla products.
     *
     * @param  $headers
     *
     */
    public function listProducts($headers)
    {
        $client = new \GuzzleHttp\Client([
            'headers' => $headers
        ]);

        $endpoint = 'https://api.salla.dev/admin/v2/products';
        $response = $client->request(
            'GET',
            $endpoint,
            ['query' => ["per_page" => 100000]]
        );
        return $response->getBody()->getContents();
    }

    /**
     * sync and store salla products to items table with inventory.
     */
    public function storeProducts()
    {
        try{
            $items = [];

            $headers = $this->getHeaders();

            $products = json_decode($this->listProducts($headers), true)['data'];

            foreach($products as $product){
                $skus = [];
                $tax_id = [];

                if($product['with_tax'] && $product['tax']['amount'] != 0){
                    $rate = $product['price']['amount'] / $product['tax']['amount'];
                    $tax_name = 'SALLA-VAT_'.$rate;

                    $taxs = [
                        'company_id' => company_id(),
                        'name' => $tax_name,
                        'rate' => $rate,
                        'created_from' => 'salla::ui',
                    ];

                    $tax = Tax::where('company_id', company_id())->name($tax_name)->first();

                    if(!isset($tax)){
                        $tax = Tax::create($taxs);
                    }

                    $tax_id = [
                        0 => optional($tax)->id
                    ];
                }

                $warehouse = Warehouse::where('company_id', company_id())->first();
                $opening_stock = 0;
                $sale_price = 0;
                $purchase_price = 0;
                $barcode = '';
                $sku = '';

                foreach($product['skus'] as $item){
                    $opening_stock += $item['stock_quantity'];
                    $sale_price = $item['sale_price']?$item['sale_price']['amount']:0;
                    $purchase_price = $product['cost_price']?$product['cost_price']:0;
                    $sku = $item['sku'];
                    $barcode = $item['barcode'];
                }

                $skus = [
                    [
                        "default_warehouse" => "true",
                        "opening_stock" => $opening_stock,
                        "reorder_level" => "0",
                        "name" => "0",
                        "variant_value_id" => "0",
                        "sku" => $sku,
                        "barcode" => $barcode,
                        "sale_price" => $sale_price,
                        "purchase_price" => $purchase_price,
                        "warehouse_id" => optional($warehouse)->id,
                    ]
                ];

                $items = [
                    "type" => $product['type']??'',
                    "name" => $product['name']??'',
                    "sale_information" => "true",
                    "purchase_information" => "false",
                    "sale_price" => $product['sale_price']?$product['sale_price']['amount']:0,
                    "purchase_price" => $product['cost_price']?$product['cost_price']:0,
                    "returnable" => "false",
                    "track_inventory" => "true",
                    "add_variants" => null,
                    "sku" => $product['sku'],
                    "barcode" => $product['sku'].$product['id'],
                    "items" => $skus,
                    "item_backup" => [
                        [
                            "default_warehouse" => null,
                            "opening_stock" => null,
                            "reorder_level" => null,
                            "name" => null,
                            "variant_value_id" => null,
                            "sku" => null,
                            "barcode" => null,
                            "sale_price" => null,
                            "purchase_price" => null,
                        ]
                    ],
                    "variants" => [
                        [
                            "variant_id" => null,
                        ]
                    ],
                    "enabled" => "1",
                    "description" => strip_tags(htmlspecialchars_decode($product['description'])),
                    "category_id" => optional(Category::first())->id,
                    "tax_ids" => $tax_id,
                    "unit" => $product['weight_type'],
                    "company_id" => company_id(),
                    "created_by" => user_id(),
                    "created_from" => "salla::ui"
                ];

                $sallaAccountingItem = SallaAccountingItems::where('salla_id', $product['id'])->first();

                if(!isset($sallaAccountingItem)){
                    $item = $this->dispatch(new CreateItem($items));

                    DB::table('salla_accounting_items')->insert([
                        'item_id' => optional($item)->id,
                        'salla_id' => $product['id']
                    ]);
                }
            }

        } catch(Exception $e){
            info($e->getMessage());
            return false;
        }

        return redirect()->back();
    }

    /**
     * get salla access token from setting stored.
     */
    public function token()
    {
        return optional(SallaAccounting::where('company_id', company_id())->first())->access_token;
    }


    /**
     * get Orders from salla to store invoices in Akunting.
     *
     */
    public function storeOrders()
    {
        try{
            $invoices = Document::where('company_id', company_id())->where('created_from', 'salla::ui')->get();

            foreach($invoices as $invoice){
                $this->dispatch(new DeleteDocument($invoice));
            }

            $headers = $this->getHeaders();

            $endpoint = 'https://api.salla.dev/admin/v2/orders';
            $orders = json_decode($this->listOrders($headers, $endpoint), true);

            for($i = 2; $i <= $orders['pagination']['totalPages']; $i++){
                if(isset($orders['pagination']['links']['next'])){
                    $nextEndPoint = $endpoint.'?page='.$i;
                    foreach(json_decode($this->listOrders($headers, $nextEndPoint), true)['data'] as $order){
                        $orders['data'][] = $order;
                    }
                }
            }

            foreach($orders['data'] as $order){
                $order_id = $order['id'];
                $orderDetail = json_decode($this->getOrderDetails($headers, $order_id), true);
                $this->storeOrder($orderDetail, company_id());
            }

        } catch(Exception $e){
            info($e->getMessage());
            return false;
        }

        return redirect()->back();
    }

    /**
     * get Headers for Client Request.
     *
     */
    public function getHeaders()
    {
        $sallaClientId = config('salla.client_id');
        $sallaClientSecretKey = config('salla.client_secret');

        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer '. $this->token(),
            "key" =>  $sallaClientId,
            "value" => $sallaClientSecretKey
        ];

        return $headers;
    }

    /**
     * List salla Orders.
     *
     * @param  $headers
     *
     */
    public function listOrders($headers, $endpoint)
    {
        $client = new \GuzzleHttp\Client([
            'headers' => $headers
        ]);

        $response = $client->request(
            'GET',
            $endpoint,
        );

        return $response->getBody()->getContents();
    }


     /**
     * List salla Orders.
     *
     * @param  $headers
     *
     */
    public function getOrderDetails($headers, $order_id)
    {
        $client = new \GuzzleHttp\Client([
            'headers' => $headers
        ]);

        $endpoint = 'https://api.salla.dev/admin/v2/orders/'. $order_id;
        $response = $client->request(
            'GET',
            $endpoint,
        );

        return $response->getBody()->getContents();
    }
}
