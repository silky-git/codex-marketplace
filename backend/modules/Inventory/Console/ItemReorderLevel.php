<?php

namespace Modules\Inventory\Console;

use App\Jobs\Document\CreateDocument;
use App\Models\Auth\User;
use App\Models\Common\Company;
use App\Models\Common\Contact;
use App\Models\Module\Module;
use Date;
use Illuminate\Console\Command;
use App\Models\Common\Item;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use App\Traits\Documents;
use Carbon\Carbon;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Notifications\ItemReorderLevel as Notification;
use Modules\Marketplace\Http\Traits\OrderTrait;
use App\Events\Document\DocumentSent;
use App\Models\Document\DocumentItem;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\DocumentItem as InventoryDocumentItem;

class ItemReorderLevel extends Command
{
    use Documents, OrderTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:reorder_level';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send item reorder level for inventory';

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
        // Disable model cache
        config(['laravel-model-caching.enabled' => false]);

        // Get all companies
        $company_ids = Module::withoutGlobalScopes()->alias('inventory')->enabled()->pluck('company_id');

        foreach ($company_ids as $company_id) {
            $company = Company::find($company_id);

            if (null === $company) {
                continue;
            }

            $this->info('Sending inventory item reorder level for ' . $company->name . ' company.');

            // Set company
            $company->makeCurrent();

            //Don't send notification if disabled
            if (false === (bool) setting('inventory.reorder_level_notification')) {
                $this->info('Sending inventory item reorder level notification disabled by ' . $company->name . '.');

                continue;
            }

            $this->remind($company);
        }

        Company::forgetCurrent();
    }

    protected function remind($company)
    {
        $items = Item::cursor();

        foreach ($items as $item) {
            $inventory_items = $item->inventory()->where('reorder_reminded', 0)->get();

            if (empty($inventory_items)) {
                continue;
            }

            foreach ($inventory_items as $inventory_item) {
                if ($inventory_item->opening_stock <= $inventory_item->reorder_level) {
                    try {
                        foreach ($company->users as $user) {
                            if (!$user->can('read-notifications')) {
                                continue;
                            }

                            $reads = $user->Notifications;

                            $dublicate = false;

                            foreach ($reads as $read) {
                                $data = $read->getAttribute('data');

                                if (isset($data['inventory_item_ids']) == false) {
                                    continue;
                                }

                                if ($data['inventory_item_id'] == $inventory_item->id) {
                                    $dublicate = true;
                                }
                            }

                            if ($dublicate == true) {
                                continue;
                            }
                            $user->notify(new Notification($inventory_item));

                            $inventory_item->reorder_reminded = 1;
                            $inventory_item->save();
                        }

                        if (isset($inventory_item->vendor_id) && isset($inventory_item->reorder_quantity)) {
                            $contact = Contact::withoutGlobalScope('App\Scopes\Company')->find($inventory_item->vendor_id);
                            $vendor = User::withoutGlobalScope('App\Scopes\Company')->where('email', $contact->email)->first();
                            $poRequestData = $this->preparePoRequest($inventory_item, $company);
                            $po = Bus::dispatchNow(new CreateDocument($poRequestData));
                            if (isset($vendor)) {
                                $vendorItem = Item::where('company_id', $vendor->companies[0]->id)->name($inventory_item->item->name)->first();
                                if (isset($vendorItem)) {
                                    $vendorInventoryItem = InventoryItem::where('company_id', $vendor->companies[0]->id)->where('item_id', $vendorItem->id)->first();
                                    $poRequestData["document_number"] = $this->getNextDocumentNumber('bill');
                                    $poRequestData["type"]  = "bill";
                                    $poRequestData["status"] = 'received';
                                    $poRequestData['order_number']  = $poRequestData["document_number"];
                                    $poRequestData['related_purchase_order_id'] = $po["id"];
                                    $response = Bus::dispatchNow(new CreateDocument($poRequestData));
                                    $document_items = DocumentItem::withoutGlobalScope('App\Scopes\Company')->where('document_id', $response['id'])->get();
                                    foreach ($document_items as $document_item) {
                                        InventoryDocumentItem::create([
                                            'company_id'        => $document_item->company_id,
                                            'type'              => $document_item->type,
                                            'document_id'       => $document_item->document_id,
                                            'document_item_id'  => $document_item->id,
                                            'item_id'           => $item->id,
                                            'warehouse_id'      => $inventory_item->warehouse_id,
                                            'quantity'          => $document_item->quantity,
                                            'created_from'      => 'inventory::ui',
                                            'created_by'        => null,
                                        ]);
                                    }
                                    $salesOrderRequest = $this->prepareSalesOrderRequest($vendorInventoryItem, $inventory_item);
                                    $salesOrderRequest['related_purchase_order_id']  = $po["id"];
                                    $sales_created = $this->createSalesOrder($vendorItem->company_id, $company, $salesOrderRequest);
                                }
                            }
                        }
                    } catch (\Throwable $e) {
                        $this->error($e->getMessage());

                        report($e);
                    }
                }
            }
        }
    }

    protected function preparePoRequest($inventory_item, $company)
    {
        $purchasePrice = isset($inventory_item->batch_id) ? $inventory_item->batch->purchase_price : $inventory_item->item->purchase_price;

        $type = 'purchase-order';

        if ($alias = config('type.document.' . $type . '.alias')) {
            $type = $alias . '.' . str_replace('-', '_', $type);
        }

        $prefix = setting($type . '.number_prefix');
        $next = setting($type . '.number_next');
        $digit = setting($type . '.number_digit');

        $documentNumber = $prefix . str_pad($next, $digit, '0', STR_PAD_LEFT);
        $contact = Contact::withoutGlobalScope('App\Scopes\Company')->find($inventory_item->vendor_id);

        $reorderQuantity = $inventory_item->reorder_quantity;

        if(setting('inventory.reorder_quantity_recommendation')){
            $reorderQuantity = $inventory_item->opening_stock_value - $inventory_item->opening_stock ;
        }

        return [
            "document_number" => $documentNumber,
            "due_at" => Carbon::now()->addHours('24'),
            "items" => [
                [
                    "item_id" => $inventory_item->item_id,
                    "name" => $inventory_item->item->name,
                    "description" => $inventory_item->item->description,
                    "quantity" => $reorderQuantity,
                    "price" => $purchasePrice,
                    "tax_ids" => [],
                    "total" => $purchasePrice * $reorderQuantity,
                    "grand_total" => $purchasePrice * $reorderQuantity,
                ]
            ],
            "currency_rate" => "1",
            "type" => "purchase-order",
            "status" => "draft",
            "amount" => 0,
            "currency_code" => "SAR",
            "issued_at" => Carbon::now(),
            "contact_id" => $inventory_item->vendor_id,
            "contact_name" => $contact->name,
            "contact_email" => $contact->email,
            "contact_country" => $contact->country,
            "company_id" => $company->id
        ];
    }

    protected function prepareSalesOrderRequest($vendorInventoryItem, $companyInventoryItemId)
    {
        $salePrice = isset($companyInventoryItemId->batch_id) ? $companyInventoryItemId->batch->purchase_price : $companyInventoryItemId->item->purchase_price;
        $item = $vendorInventoryItem->item()->where('company_id', $vendorInventoryItem->company_id)->first();

        $reorderQuantity = $companyInventoryItemId->reorder_quantity;

        if(setting('inventory.reorder_quantity_recommendation')){
            $reorderQuantity = $companyInventoryItemId->opening_stock_value - $companyInventoryItemId->opening_stock ;
        }

        return [
            "due_at" => Carbon::now()->addHours('24'),
            "issued_at" => Carbon::now(),
            "currency_code" => "SAR",
            "currency_rate" => "1",
            "items" => [
                [
                    "item_id" => $vendorInventoryItem->item_id,
                    "name" => $item->name,
                    "description" => $item->description,
                    "quantity" => $reorderQuantity,
                    "price" => $salePrice,
                    "tax_ids" => [],
                    "total" => $salePrice * $reorderQuantity,
                    "grand_total" => $salePrice * $reorderQuantity,
                ]
            ],
        ];
    }

    public function createSalesOrder($vendorId, $currentCompany, $order)
    { //create sales document for each item owner(vendor) with distinct
        $documentCategory = Category::withoutGlobalScope('App\Scopes\Company')->where('company_id', $vendorId)->income()->first();
        $contact = $this->createContact($vendorId, $currentCompany); //create contact(from current company) with type customer for each vendor
        $order['document_number'] = $this->getNextDocumentNumber('sales-order');
        $order['type'] = 'sales-order';
        $order['company_id'] = $vendorId;
        $order['status'] = 'draft';
        $order['contact_id'] = $contact['id'];
        $order['contact_name'] = $contact['name'];
        $order['contact_email'] = $contact['email'];
        $order['contact_phone'] = $contact['phone'];
        $order['contact_address'] = $contact['address'];
        $order['contact_city'] = $contact['city'];
        $order['contact_zip_code'] = $contact['zip_code'];
        $order['contact_country'] = $contact['country'];
        $order['category_id'] = $documentCategory->id;
        $response = Bus::dispatchNow(new CreateDocument($order));
        
        // $this->markSalesSent($response['id']);
        // $order['document_number'] = $this->getNextDocumentNumber('invoice');
        // $order['type'] = 'invoice';
        // $response2 = Bus::dispatchNow(new CreateDocument($order));
        // $this->markInvoiceSent($response2['id']);


        return true;
    }

    public function markSalesSent($id)
    {
        $docmment = Document::withoutGlobalScope('App\Scopes\Company')->find($id);
        $this->markSent($docmment);
        $docmment->status = 'invoiced';
        $docmment->save();
        $this->make_item_qnty_reserved($id);
    }
    public function markInvoiceSent($id)
    {
        $docmment = Document::withoutGlobalScope('App\Scopes\Company')->find($id);
        event(new DocumentSent($docmment));
    }

    /**
     * Mark the sales order as sent.
     *
     * @param \Modules\SalesPurchaseOrders\Models\SalesOrder\Model $salesOrder
     *
     */
    public function markSent(Document $salesOrder)
    {
        event(new DocumentSent($salesOrder));
    }


    public function make_item_qnty_reserved($id)
    {
        $itemsIds = DB::table('document_items')->where('document_id', $id)->pluck('item_id');
        $docemnt_items = DB::table('document_items')->where('document_id', $id)->get();
        $invItems = DB::table('inventory_items')->whereIn('item_id', $itemsIds)->get();
        foreach ($invItems as $item) {
            foreach ($docemnt_items as $ditem) {
                if ($ditem->item_id == $item->item_id) {
                    DB::table('inventory_items')->where('id', $item->id)->update([
                        'reserved_stock' => $item->reserved_stock  +  $ditem->quantity,
                        'opening_stock' => $item->opening_stock  -  $ditem->quantity
                    ]);
                }
            }
        }
    }
}
