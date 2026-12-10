<?php

namespace Modules\Salla\Http\Controllers;

use Modules\Salla\Models\SallaAccountingItems;
use Modules\Inventory\Jobs\Items\CreateItem;
use Modules\Inventory\Jobs\Items\DeleteItem;
use Modules\Inventory\Jobs\Items\UpdateItem;
use App\Jobs\Document\CreateDocument;
use Illuminate\Support\Facades\DB;
use App\Abstracts\Http\Controller;
use App\Jobs\Banking\CreateAccount;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Jobs\Common\CreateContact;
use App\Models\Setting\Category;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Common\ItemTax;
use App\Models\Document\Document;
use App\Models\Setting\Tax;
use Carbon\Carbon;
use Exception;
use Modules\Inventory\Jobs\ItemGroups\UpdateItemGroup;
use Modules\Inventory\Jobs\Variants\CreateVariant;
use Modules\Inventory\Jobs\Variants\UpdateVariant;
use Modules\Inventory\Models\Item as ModelsItem;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Models\ItemGroupItem;
use Modules\Inventory\Models\Variant;
use Modules\Inventory\Models\Warehouse;
use Modules\Salla\Models\SallaAccounting;
use Salla\OAuth2\Client\Provider\Salla;

class SallaController extends Controller
{

    public function sallaAuth()
    {
        $redirect_url = url()->previous();

        if(str_contains($redirect_url, 'salla/settings')){
            SallaAccounting::updateOrCreate([
                'company_id' => company_id()
            ],
            [
                'redirect_url' => url()->previous(),
            ]);
        }

        $sallaClientId = config('salla.client_id');
        $sallaClientSecretKey = config('salla.client_secret');
        $sallaWebhookSecret = config('salla.webhook_secret');

        $provider = new Salla([
            'clientId'     => $sallaClientId, // The client ID assigned to you by Salla
            'clientSecret' => $sallaClientSecretKey, // The client password assigned to you by Salla
            'redirectUri'  => route('auth.token'), // the url for current page in your service
        ]);

        if (empty($_GET['code'])) {
            $authUrl = $provider->getAuthorizationUrl([
                'scope' => 'offline_access',
                'state' => "1111111111_".company_id(),
            ]);

            header('Location: '.$authUrl);
            exit;
        }

        try {

            $company_id = explode('_', request()->state)[1];

            $token = $provider->getAccessToken('authorization_code', [
                'code' => $_GET['code']
            ]);

            $user = $provider->getResourceOwner($token);

            $sallaAccunting = SallaAccounting::where('company_id', $company_id)->first();

            $accessToken  = $token->getToken();
            $expireDate   = $token->getExpires();
            $refreshToken = $token->getRefreshToken();

            $sallaAccunting->update([
                'merchant_id' => $user->toArray()['merchant']['id'],
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'expire_date_token' => date("Y-m-d", $expireDate),
            ]);

            $headers = [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer '. $accessToken,
                "key" =>  $sallaClientId,
                "value" => $sallaClientSecretKey
            ];

            $salla_redirect_url =url("salla/redirect");

            $items = [
                [
                    "name"=> "Order Created Webhook",
                    "event"=> "order.created",
                    "version"=> 2,
                    "rule"=> "payment_method = mada",
                    "url"=> $salla_redirect_url,
                    "security_strategy" => "signature",
                    "secret"=> $sallaWebhookSecret
                ],
                [
                    "name"=> "Product Created Webhook",
                    "event"=> "product.created",
                    "version"=> 2,
                    "rule"=> "payment_method = mada",
                    "url"=> $salla_redirect_url,
                    "security_strategy" => "signature",
                    "secret"=> $sallaWebhookSecret
                ],
                [
                    "name"=> "Product Updated Webhook",
                    "event"=> "product.updated",
                    "version"=> 2,
                    "rule"=> "payment_method = mada",
                    "url"=> $salla_redirect_url,
                    "security_strategy" => "signature",
                    "secret"=> $sallaWebhookSecret
                ],
                [
                    "name"=> "Product Deleted Webhook",
                    "event"=> "product.deleted",
                    "version"=> 2,
                    "rule"=> "payment_method = mada",
                    "url"=> $salla_redirect_url,
                    "security_strategy" => "signature",
                    "secret"=> $sallaWebhookSecret
                ]
            ];

            foreach($items as $item){
                $this->createWebhook($item, $headers);
            }

            return redirect()->to($sallaAccunting->redirect_url);

        } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
            info($e->getMessage());
        }
    }

    /**
     * create webhooks.
     *
     * @param  $items
     * @param  $headers
     *
     * @return Response
     */
    public function createWebhook($items, $headers)
    {
        try{
            $body = $items;

            $client = new \GuzzleHttp\Client([
                'headers' => $headers
            ]);

            $endpoint = 'https://api.salla.dev/admin/v2/webhooks/subscribe';
            $response = $client->request(
                'POST',
                $endpoint,
                [
                    'json' => $body
                ]
            );

            return json_decode($response->getBody()->getContents());

        }catch (Exception $e){
            info('ERROR FROM WEBHOOK '.$e->getMessage());
            return false;
        }
    }

    /**
     *
     * invoke function build on salla event.
     */
    public function sallaRedirect()
    {
        $data = json_decode($this->compareDataWithComputedHMAC(), true);

        if(isset($data)){

            $companyId = optional(SallaAccounting::where('merchant_id',$data['merchant'])->first())->company_id;

            if ($data['event'] == "order.created") {
                $this->storeOrder($data, $companyId);
            }

            if ($data['event'] == "product.created") {
                $this->storeProduct($data, $companyId);
            }

            if ($data['event'] == "product.updated") {
                $this->updateProduct($data, $companyId);
            }

            if ($data['event'] == "product.deleted") {
                $this->deleteProduct($data, $companyId);
            }
        }

    }

    /**
     *
     * validate data from salla to check is vaild.
     */
    public function compareDataWithComputedHMAC()
    {
        $result = response()->json([]);

        $secret = getenv('SALLA_WEBHOOK_SECRET');
        $hmac_header = $_SERVER['HTTP_X_SALLA_SIGNATURE'];
        $data = file_get_contents('php://input');
        $computedHMAC = hash_hmac('sha256', $data, $secret);

        if ($hmac_header === $computedHMAC) {
            $result = $data;
        }

        return $result;
    }

    /**
     *
     * function to sync salla orders to store invoice.
     * @param $data
     * @param Integer $id
     */
    protected function storeOrder($order, $id)
    {
        try{
            $customer = $order['data']['customer'];

            $contact = Contact::where('email', $customer['email'])->where('company_id', $id)->first();

            if (!isset($contact)) {
                $customer['company_id'] = $id;
                $customer['type'] = "customer";
                $customer['name'] = $customer['first_name'] . ' ' . $customer['last_name'];
                $customer['phone'] =  $customer['mobile_code'] . ' ' . $customer['mobile'];
                $customer['currency_code'] = $customer['currency'];
                $customer['address'] =  $customer['location'];

                // store Customer conatct
                $contact = $this->dispatch(new CreateContact($customer));
            }

            $items = $order['data']['items'];

            $sallaItems = [];

            foreach ($items as $item) {
                $product = $item['product'];
                $accItemId = json_decode(SallaAccountingItems::where('salla_id', $product['id'])->select('item_id')->first(), true)['item_id'];
                $invoiceTax = 'true';

                $sallaItem = [
                    "item_id" => $accItemId,
                    "name" => $product['name'],
                    "description" => $product['description'],
                    "quantity" => $item['quantity'],
                    "price" => $item['amounts']['price_without_tax']['amount'],
                    "tax_ids" => $this->getTax($item, $id, null, $invoiceTax),
                    "discount" => 0,
                    "total" => $item['amounts']['total'],
                    "discount_type" => "undefined",
                    "discount_amount" => 0,
                    "de_account_id" => null,
                    "grand_total" => $item['amounts']['total'],
                ];

                array_push($sallaItems, $sallaItem);
            }

            $discount = $order['data']['amounts']['discounts']?$order['data']['amounts']['discounts'][0]['discount']:0.00;
            $document = [];

            $document['setting'] = [
                "title" => "Tax Invoice",
                "subheading" => null
            ];
            $document['document_number'] = 'INV-' . $order['data']['id'];
            $document['order_number'] = $order['data']['reference_id'];
            $document['items'] = $sallaItems;
            $document['item_backup'] = [
                "name" => null,
                "quantity" => null,
                "discount" => null,
                "description" => null,
            ];
            $document['track_inventory'] = null;
            $document['discount_amount'] = $discount?"__": "";
            $document['pre_discount'] = null;
            $document['discount'] = $discount;
            $document['currency_rate'] = 1;
            $document['pre_discount'] = null;
            $document['type'] = 'invoice';
            $document['status'] = 'paid';
            $document['amount'] = 0;
            $document['notes'] = '';
            $document['footer'] = null;
            $document['currency_code'] = $order['data']['currency'];
            $document['issued_at'] = $order['data']['date']['date'];
            $document['due_at'] = $order['data']['date']['date'];
            $document['employee_id'] = null;
            $document['category_id'] = Category::where('company_id', $id)->firstOrFail()->id;
            $document['discount_type'] = "";
            $document['contact_id'] = $contact->id;
            $document['contact_name'] = $contact->name;
            $document['contact_email'] = $contact->email;
            $document['contact_tax_number'] = $contact->tax_number;
            $document['contact_phone'] = $contact->phone;
            $document['contact_address'] = $contact->address;
            $document['contact_country'] = $contact->country;
            $document['contact_state'] = $contact->state;
            $document['contact_zip_code'] = $contact->zip_code;
            $document['contact_city'] = $contact->city;
            $document['company_id'] = $id;
            $document['created_by'] = user_id();
            $document['created_from'] = 'salla::ui';
            $document['created_at'] = $order['data']['date']['date'];
            $document['totals'] = [
                [
                    'code' => 'extra',
                    'name' => 'invoices.shipping',
                    'amount' => $order['data']['amounts']['shipping_cost']['amount']??'0.00',
                    'operator' => 'addition',
                    'company_id' => $id,
                    'type' => '',
                    'document_id' => '',
                    'sort_order' => '',
                    'created_from' => '',
                    'created_by' => ''
                ]
            ];

            $invoice = Document::where('document_number', $document['document_number'])->where('company_id', $id)->first();

            if(!isset($invoice)){

                $response = $this->ajaxDispatch(new CreateDocument($document));

                $responseDocument = $response['data'];

                if($response['success']){
                    $data = [
                        'company_id' => $id,
                        'type' => 'bank',
                        'name' => "{'en-GB' : 'Cash'}",
                        'number' => '1',
                        'currency_code' => $responseDocument['currency_code'],
                        'opening_balance' => '0.0000',
                        'bank_name' => "{'en-GB' : 'Cash'}",
                        'bank_phone' => '',
                        'bank_address' => '',
                        'enabled' => 1,
                        'created_from' => 'salla::ui',
                        'created_by' => user_id(),
                    ];

                    $account = $this->dispatch(new CreateAccount($data));

                    $request = [
                            "_method" => "POST",
                            "amount" => $responseDocument['amount'],
                            "number" => "TRA-".$responseDocument['order_number'],
                            "reference" => null,
                            "document_id" => $responseDocument['id'],
                            "category_id" => $responseDocument['category_id'],
                            "currency_code" => $responseDocument['currency_code'],
                            "currency_rate" => $responseDocument['currency_rate'],
                            "type" => "income",
                            "description" => null,
                            "payment_method" => "offline-payments.cash.1",
                            "account_id" => $account['id'],
                            "de_account_id" => $account['id'],
                            "paid_at" => $responseDocument['created_at'],
                            "currency" => "Saudi Riyal",
                            "company_id" => $id,
                            "created_from" => "salla::ui"
                    ];

                    $this->ajaxDispatch(new CreateBankingDocumentTransaction($responseDocument, $request));
                }
            }

        } catch (Exception $e){
            info($e->getMessage());
            return false;
        }

    }

    /**
     *
     * function to sync salla products to store product.
     */
    public function storeProduct($data, $id)
    {
        try {

            $product = $data['data'];
            $items = [];
            $track_inventory = "";
            $requestItems = [];

            if(isset($product['quantity'])){

                $warehouse = Warehouse::where('company_id', $id)->first();
                $track_inventory = "true";
                $requestItems = [
                    [
                        "default_warehouse" => "true",
                        "opening_stock" => $product['quantity'],
                        "default_opening_stock" => "0",
                        "opening_stock_value" => $product['quantity'],
                        "default_opening_stock_value" => "0",
                        "reorder_level" => "1",
                        "warehouse_id" => $warehouse->id,
                    ]
                ];
            }

            $items = [
                "type" => $product['type']??'',
                "name" => $product['name']??'',
                "sale_information" => "true",
                "purchase_information" => "false",
                "sale_price" => $product['price']?$product['price']['amount']:0,
                "purchase_price" => $product['cost_price']?$product['cost_price']:0,
                "returnable" => "false",
                "track_inventory" => $track_inventory,
                "add_variants" => null,
                "sku" => null,
                "barcode" => null,
                "items" => $requestItems,
                "item_backup" => [],
                "variants" => [],
                "enabled" => "1",
                "description" => strip_tags(htmlspecialchars_decode($product['description'])),
                "category_id" => optional(Category::where('company_id', $id)->first())->id,
                "tax_ids" => $this->getTax($product, $id),
                "unit" => $product['weight_type'],
                "company_id" => $id,
                "created_by" => user_id(),
                "created_from" => "salla::ui"
            ];

            $sallaAccountingItem = SallaAccountingItems::where('salla_id', $product['id'])->first();

            if(!isset($sallaAccountingItem)){
                $accItem = $this->dispatch(new CreateItem($items));

                $itemGroup = [
                    'company_id' => $id,
                    'name' => $product['name'],
                    'description' => $product['description']??null,
                    'category_id' => optional(Category::where('company_id', $id)->first())->id,
                    'enabled' => '1',
                    'tax_id' => $this->getTax($product, $id)[0],
                    'created_from' => 'salla:ui',
                    'created_by' => user_id()
                ];

                $group = ItemGroup::create($itemGroup);

                $group_item = [
                    'company_id'    => $id,
                    'item_id'       => $accItem->id,
                    'item_group_id' => $group->id,
                    'created_from' => 'salla:ui'
                ];

                ItemGroupItem::create($group_item);

                DB::table('salla_accounting_items')->insert([
                    'item_id' => $accItem->id,
                    'salla_id' => $product['id']
                ]);
            }
        } catch (Exception $e) {
            info($e->getMessage());
            return false;
        }
    }

    /**
     *
     * function to sync salla products to delete product.
     * @param $data
     */
    public function deleteProduct($data, $id)
    {
        $productId = $data['data']['id'];

        try{
            $SallaAccountingItem = SallaAccountingItems::where('salla_id', $productId)->first();

            $item = Item::whereId($SallaAccountingItem->item_id)->where('company_id', $id)->firstOrFail();

            $this->dispatch(new DeleteItem($item));

        } catch (Exception $e) {
            info($e->getMessage());
            return false;
        }
    }

    /**
     *
     * function to sync salla products to update product.
     * @param $data
     * @param Integer $id
     *
     */
    public function updateProduct($data, $id)
    {
        try{

            $product = $data['data'];

            $warehouse = Warehouse::where('company_id', $id)->first();

            if(!$product['skus']){
                $this->storeWithoutSku($product, $warehouse, $id, $data);
            }

            if(isset($product['options']) && isset($product['skus'])){
                $this->storeWithSku($product, $warehouse, $id);
            }

        } catch (Exception $e) {
            info($e->getMessage());
            return false;
        }
    }

    /**
     *
     * function to get tax id of array.
     * @param $product
     *
     */
    public function getTax($product, $id, $item = null, $invoiceTax = null)
    {
        try{
            $tax_id = [];
            $rate = $tax_name = '';

            if($invoiceTax == true){

                $rate = $product['amounts']['tax']['percent'];
                $tax_name = 'SALLA-VAT_'.$rate;

                $tax_id = $this->getTaxIds($id, $tax_name, $rate);

            }elseif($product['with_tax'] && $product['tax'] && $product['tax']['amount'] != 0){

                $rate = (($product['tax']['amount'] / $product['regular_price']['amount']) * 100) ;
                $tax_name = 'SALLA-VAT_'.$rate;

                $tax_id = $this->getTaxIds($id, $tax_name, $rate);
            }

            return $tax_id;

        }catch(Exception $e){
            info($e->getMessage());
            return false;
        }
    }

    public function getTaxIds($id = null, $tax_name = null, $rate = null)
    {

        $taxs = [
            'company_id' => $id,
            'name' => $tax_name,
            'rate' => $rate,
            'created_from' => 'salla::ui',
        ];

        $tax = Tax::where('company_id', $id)->name($tax_name)->first();

        if(!isset($tax)){

            $tax = Tax::create($taxs);

            if(isset($item)){

                ItemTax::where('item_id', $item->id)->delete();

                ItemTax::create([
                    'company_id' => $id,
                    'item_id' => $item->id,
                    'tax_id' => $tax->id,
                    'created_from' => "salla::ui",
                    'created_by' => user_id(),
                ]);
            }
        }

        $tax_id = [
            0 => $tax->id
        ];

        return $tax_id;
    }


    public function storeWithoutSku($product = null, $warehouse = null, $id = null, $data = null)
    {
        $productId = $data['data']['id'];
        $SallaAccountingItem = SallaAccountingItems::where('salla_id', $productId)->first();
        $item = Item::whereId($SallaAccountingItem->item_id)->where('company_id', $id)->firstOrFail();

        $items = [
            [
                "default_warehouse" => "true",
                "opening_stock" => $product['quantity'],
                "default_opening_stock" => "0",
                "opening_stock_value" => $product['quantity'],
                "default_opening_stock_value" => "0",
                "reorder_level" => "1",
                "warehouse_id" => $warehouse->id,
                "id" => ModelsItem::where('company_id', $id)->where('item_id', $item->id)->first()->id
            ]
        ];

        // $this->deleteRelationships($item, ['taxes']);

        $request = [
            "_method" => "PATCH",
            "type" => $product['type'] ?? '',
            "name" => $product['name'] ?? '',
            "sale_information" => "true",
            "purchase_information" => $product['cost_price'] ? "true" : "false",
            "sale_price" => $product['sale_price'] ? $product['sale_price']['amount'] : 0,
            "purchase_price" => $product['cost_price'] ? $product['cost_price']: 0,
            "returnable" => "false",
            "track_inventory" => "true",
            "sku" => $product['sku'],
            "barcode" => false,
            "items" => $items,
            "item_backup" => [
                [
                    "default_warehouse" => null,
                    "opening_stock" => null,
                    "default_opening_stock" => null,
                    "opening_stock_value" => null,
                    "default_opening_stock_value" => null,
                    "reorder_level" => null,
                ]
            ],
            "description" => strip_tags(htmlspecialchars_decode($product['description'])),
            "category_id" => Category::where('company_id', $id)->firstOrFail()->id,
            "tax_ids" => $this->getTax($product, $id, $item),
            "enabled" => "1",
            "variants" => [
                [
                    "variant_id" => null
                ]
            ],
            "unit" => $product['weight_type'],
            "company_id" => $id,
        ];

        $this->ajaxDispatch(new UpdateItem($item, $request));
    }

    public function storeWithSku($product = null, $warehouse = null, $id = null)
    {
        $item_back = $variants = $optionItems = $options = $arr = $group_items = $realted = $values =[];

        $productOptions = $product['options'];
        $productSkus = $product['skus'];

        foreach($productOptions as $option){
            foreach($option['values'] as $value){
                $optionItems[$value['option_id']][] = [
                    "name" => $value['name']
                ];

                $arr[$value['id']]= [
                    'name'=> $value['name'],
                    'id' => $value['id'],
                ];
                array_push($realted, $value['id']);
            }

            $options = [
                "name" => $option['name'],
                "enabled" => "1",
                "items" => $optionItems[$option['id']],
                "item_backup" => [
                    [
                        "name" => null
                    ]
                ],
                "company_id" => $id,
                "created_from" => 'salla::ui',
                "created_by" => user_id()
            ];

            $variant = Variant::where('created_from', 'salla::ui')->where('name', $option['name'])->where('company_id', $id)->first();

            if(!$variant){
                $variant = $this->ajaxDispatch(new CreateVariant($options))['data'];
            }else{
                $variant = $this->ajaxDispatch(new UpdateVariant($variant, $options))['data'];
            }

            $variant_values = [
                'variant_id' => $variant ? $variant['id'] : '',
                'variant_values' => $variant->values ? $variant->values()->where('company_id', $id)->whereNull('deleted_at')->pluck('id')->toArray() : []
            ];

            array_push($variants, $variant_values);
        }

        foreach(array_column($variants, 'variant_values') as $valu){
            foreach($valu as $val){
                array_push($values, $val);
            }
        }

        foreach($productSkus as $sku){
            $relatedName = '';

            foreach($sku['related_options'] as $relatedOption){
                $relatedName .= $arr[$relatedOption]['name'] . '-';
            }

            $realtedValuesCombine = array_combine($realted, $values);

            $relatedVariantValues = [];
            foreach($sku['related_option_values'] as $value){
                array_push($relatedVariantValues, $realtedValuesCombine[$value]);
            }

            $group_items [] = [
                "name" => $product['name']. "(". rtrim($relatedName, '-') .")",
                "variant_value_id" =>  $relatedVariantValues,
                "variant_id" => array_column($variants, 'variant_id'),
                "sku" => $sku['sku'],
                "barcode" => $sku['barcode'],
                "sale_price" => $sku['sale_price']['amount'],
                "purchase_price" => $sku['price']['amount'],
                "warehouse_id" => $warehouse->id,
                "opening_stock" => $sku['stock_quantity'],
                "reorder_level" => "1",
            ];
        }

        $items = [
            "product_id" => $product['id'],
            "name" => $product['name'] ?? '',
            "type" => $product['type'] ?? '',
            "variants" => $variants,
            "items" =>  $group_items,
            "item_backup" => $item_back,
            "description" => strip_tags(htmlspecialchars_decode($product['description'])),
            "category_id" => optional(Category::where('company_id', $id)->first())->id,
            "unit" => $product['weight_type'],
            "company_id" => $id,
            "tax_ids" => $this->getTax($product, $id),
            "created_by" => user_id(),
            "enabled" => "1",
            "created_from" => "salla::ui"
        ];

        try{

            $item_group = ItemGroup::where('company_id', $id)->where('name', $product['name'])->first();

            if($item_group){
                $this->ajaxDispatch(new UpdateItemGroup($item_group, $items));
            }

        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function returnItems($warehouse = null)
    {
        $items = [
            [
                "default_warehouse" => "true",
                "opening_stock" => "0",
                "reorder_level" => "0",
                "name" => "0",
                "variant_value_id" => "0",
                "sku" => "0",
                "barcode" => "0",
                "sale_price" => "0",
                "purchase_price" => "0",
                "warehouse_id" => $warehouse->id,
            ]
        ];

        return $items;
    }
}
