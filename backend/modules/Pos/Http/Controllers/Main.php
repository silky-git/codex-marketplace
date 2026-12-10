<?php

namespace Modules\Pos\Http\Controllers;

use App\Models\Auth\Permission;
use App\Models\Setting\Currency;
use App\Abstracts\Http\Controller;
use App\Models\Setting\Category;
use App\Models\Setting\Tax;
use App\Utilities\Str;
use AWS\CRT\Log;
use Modules\Pos\Models\CashRegister;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Models\Order as Document;
use Modules\Pos\Services\InventoryIntegration;

use function OpenTelemetry\API\Trace\trace;

class Main extends Controller
{
    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('register-close');
    }

    public function __invoke()
    {
        $currency = Currency::where('code', setting('default.currency'))->first();

        $translations = [
            'customer'        => trans_choice('general.customers', 1),
            'payment'         => trans_choice('general.payments', 1),
            'qty'             => trans('pos::pos.qty'),
            'disc'            => trans('pos::pos.disc'),
            'price'           => trans('pos::pos.price'),
            'cancel'          => trans('general.cancel'),
            'clear_customer'  => trans('pos::pos.clear_customer'),
            'search_customer' => trans('pos::pos.search_customer'),
            'name'            => trans('general.name'),
            'address'         => trans('general.address'),
            'phone'           => trans('general.phone'),
            'email'           => trans('general.email'),
            'total'           => trans('pos::pos.total'),
            'back'            => trans('pos::pos.back'),
            'validate'        => trans('pos::pos.validate'),
            'remaining'       => trans('pos::pos.remaining'),
            'change'          => trans('general.change'),
            'total_due'       => trans('pos::pos.total_due'),
            'cash'            => trans('general.cash'),
            'card'            => trans('pos::pos.card'),
            'split'           => trans('pos::pos.split'),
            'receipt'         => trans('pos::pos.receipt'),
            'new_order'       => trans('general.title.new', ['type' => trans_choice('pos::general.orders', 1)]),
            'print_receipt'   => trans('general.print') . ' ' . trans('pos::pos.receipt'),
            'send'            => trans('general.send'),
            'search_items'    => trans('general.search') . ' ' . trans_choice('general.items', 2),
            'save'            => trans('general.save'),
            'warehouse_warning' => trans('pos::pos.warehouse_warning'),
            'Enter_or_scan_SKU_of_the_product' => trans('pos::pos.Enter_or_scan_SKU_of_the_product'),
            'ShowPrice'                        => trans('pos::pos.ShowPrice'),
            'Again'                            => trans('pos::pos.Again'),

            'categories'                        => trans('pos::pos.categories'),
            'search_products'                   => trans('pos::pos.search_products'),
            'menu'                              => trans('pos::pos.menu'),
            'Price_Inquiry'                     => trans('pos::pos.Price_Inquiry'),
            'Last_order'                        => trans('pos::pos.Last_order'),
            'product_added'                     => trans('pos::pos.product_added'),
            'no_products'                       => trans('pos::pos.no_products'),
            'new_orders'                        => trans('pos::pos.new_orders'),
            'discount'                          => trans('pos::pos.discount'),
            'discount_amount'                   => trans('pos::pos.discount_amount'),
            'apply'                             => trans('pos::pos.apply'),
            'print_receipt'                     => trans('pos::pos.print_receipt'),
            'continue'                          => trans('pos::pos.continue'),
            'customer'                          => trans('pos::pos.customer'),
            'payment'                           => trans('pos::pos.payment'),
            'enter_email_phone'                 => trans('pos::pos.enter_email_phone'),
            'send_whatsapp'                     => trans('pos::pos.send_whatsapp'),
            'send_email'                        => trans('pos::pos.send_email'),
            'do_want_send_email_phone_recipt'   => trans('pos::pos.do_want_send_email_phone_recipt'),
            'choose_payment_method'             => trans('pos::pos.choose_payment_method'),
            'success_add'                       => trans('pos::pos.success_add'),
            'valid_payment_type_is_required'    => trans('pos::pos.valid_payment_type_is_required'),
            'cash_amount_is_required'           => trans('pos::pos.cash_amount_is_required'),
            'card_amount_is_required'           => trans('pos::pos.card_amount_is_required'),
            'remainder_should_be_zero'          => trans('pos::pos.remainder_should_be_zero'),
            'clear_all'                         => trans('pos::pos.clear_all'),
            'add_manual'                        => trans('pos::pos.add_manual'),
            'pay_and_print'                     => trans('pos::pos.pay_and_print'),
            'scan_barcode'                      => trans('pos::pos.scan_barcode'),
            'back_to_list'                      => trans('pos::pos.back_to_list'),
            'scan_mode'                         => trans('pos::pos.scan_mode'),
            'Scanner_mode'                         => trans('pos::pos.Scanner_mode'),
            'payment_confirmed'                 => trans('pos::pos.payment_confirmed'),
            'tax'                               => trans('pos::pos.tax'),
            'no_products_selected'              => trans('pos::pos.no_products_selected'),
            'add_product'                       => trans('pos::pos.add_product'),
            'enter_barcode'                     => trans('pos::pos.enter_barcode'),
            'search_with_barcode'               => trans('pos::pos.search_with_barcode'),
            'add'                               => trans('general.add'),

            'paylink'                           => trans('pos::pos.paylink'),
            'payment_not_found'                 => trans('pos::pos.payment_not_found'),

            "suspends" => [
                'title'                         => trans('pos::suspends.title'),
                'add_suspend'                   => trans('pos::suspends.add_suspend'),
                'customer_name'                 => trans('pos::suspends.customer_name'),
                'number_products'               => trans('pos::suspends.number_products'),
                'time'                          => trans('pos::suspends.time'),
                'note'                          => trans('pos::suspends.note'),
                'invoice_total'                 => trans('pos::suspends.invoice_total'),
                'suspends_list'                 => trans('pos::suspends.suspends_list'),
                'products'                      => trans('pos::suspends.products'),
                'retrieve'                      => trans('pos::suspends.retrieve'),
                'suspend_has_been_deleted'      => trans('pos::suspends.suspend_has_been_deleted'),
                'products_are_not_selected'     => trans('pos::suspends.products_are_not_selected'),
                'suspend_added'                 => trans('pos::suspends.suspend_added'),
            ],

            "sell_returns" => [
                'title'                     => trans('pos::sellreturn.title'),
                'invoice_not_found'         => trans('pos::sellreturn.invoice_not_found'),
                'enter_invoice'             => trans('pos::sellreturn.enter_invoice'),
                'invoice_number'            => trans('pos::sellreturn.invoice_number'),
                'continue'                  => trans('pos::sellreturn.continue'),
                'invoice_no'                => trans('pos::sellreturn.invoice_no'),
                'customer_name'             => trans('pos::sellreturn.customer_name'),
                'date'                      => trans('pos::sellreturn.date'),
                'served_by'                 => trans('pos::sellreturn.served_by'),
                'paid'                      => trans('pos::sellreturn.paid'),
                'discount'                  => trans('pos::sellreturn.discount'),
                'total_refund'              => trans('pos::sellreturn.total_refund'),
                'return'                    => trans('pos::sellreturn.return'),
                'qty'                       => trans('pos::sellreturn.qty'),
                'search_item'              => trans('pos::sellreturn.search_item'),
                'no_items_to_return'        => trans('pos::sellreturn.no_items_to_return'),
            ],

            "permissions" => [
                'title'                             => trans('pos::permissions.title'),
                'invalid_credentials'               => trans('pos::permissions.invalid_credentials'),
                'manager'                           => trans('pos::permissions.manager'),
                'password'                          => trans('pos::permissions.password'),
                'enter_manager_password'            => trans('pos::permissions.enter_manager_password'),
            ],

            "customer" => [
                'title'                             => trans('pos::pos.customer.title'),
                'choose_customer'                   => trans('pos::pos.customer.choose_customer'),
                'search_for_customer'               => trans('pos::pos.customer.search_for_customer'),
                'name'                              => trans('pos::pos.customer.name'),
                'address'                           => trans('pos::pos.customer.address'),
                'phone'                             => trans('pos::pos.customer.phone'),
                'email'                             => trans('pos::pos.customer.email'),
                'no_customer_found'                 => trans('pos::pos.customer.no_customer_found'),
                'add_customer'                      => trans('pos::pos.customer.add_customer'),
                'new_customer'                      => trans('pos::pos.customer.new_customer'),

                'general'                           => trans('pos::pos.customer.general'),
                'other'                             => trans('pos::pos.customer.other'),
                'enter'                             => trans('pos::pos.customer.enter'),
                'tax_number'                        => trans('pos::pos.customer.tax_number'),
                'currency'                          => trans('pos::pos.customer.currency'),
                'city'                              => trans('pos::pos.customer.city'),
                'postal_code'                       => trans('pos::pos.customer.postal_code'),
                'state'                             => trans('pos::pos.customer.state'),
                'website'                           => trans('pos::pos.customer.website'),
                'reference'                         => trans('pos::pos.customer.reference'),

                'customer_added'                    => trans('pos::pos.customer.customer_added'),
                'something_went_wrong'              => trans('pos::pos.customer.something_went_wrong'),
                'fill_required_fields'              => trans('pos::pos.customer.fill_required_fields'),
                'truffle_workflow' => trans("pos::pos.customer.truffle_workflow"),
                "car_brand" => trans("pos::pos.customer.car_brand"),
                "car_plate_no" => trans("pos::pos.customer.car_plate_no"),
                "car_plate_img" => trans("pos::pos.customer.car_plate_img"),
                "number_person_in_car" => trans("pos::pos.customer.number_person_in_car"),
                'car_brands_list' => trans('pos::pos.customer.car_brands_list'),

            ],

            "close_shift" => [
                "title" =>  trans('pos::cash-register.close_shift.title'),
                "branch_name" =>  trans('pos::cash-register.close_shift.branch_name'),
                "user_name" => trans('pos::cash-register.close_shift.user_name'),
                "total_sales" =>  trans('pos::cash-register.close_shift.total_sales'),
                "open_amount" =>  trans('pos::cash-register.close_shift.open_amount'),
                "refund_amount" =>  trans('pos::cash-register.close_shift.refund_amount'),
                "cash_income_amount" =>  trans('pos::cash-register.close_shift.cash_income_amount'),
                "card_income_amount" =>  trans('pos::cash-register.close_shift.card_income_amount'),
                "cash_expense_amount" =>  trans('pos::cash-register.close_shift.cash_expense_amount'),
                "cant_close" =>  trans('pos::cash-register.close_shift.cant_close'),

            ],

            "top_company_category" => trans("general.top_company_category"),
            "pay_nami" => trans('pos::pos.pay_nami'),
            "offline_card_payment" => trans('pos::pos.offline_card_payment'),
            "Products_menu" =>  trans('pos::pos.Products_menu'),
            'orders_View' => trans("pos::pos.orders_View"),
            'suspends_Orders' => trans('pos::pos.suspends_Orders'),
            'items_View' => trans("pos::pos.items_View"),
            "Orders_Screen" => trans("pos::pos.Orders_Screen"),
            "Clear" => trans("pos::pos.Clear"),
            "All_Orders" => trans("pos::pos.All_Orders"),
            "document_number" => trans("pos::pos.document_number"),
            "contact_name" => trans("pos::pos.contact_name"),
            "issued_at" => trans("pos::pos.order_date"),
            "order_type" => trans("pos::pos.order_type"),
            "payment_methods" => trans("pos::pos.payment_methods"),
            "amount" => trans("pos::pos.amount"),
            "status" => trans("pos::pos.status"),
            "action" => trans("pos::pos.action"),
            'Image' => trans("pos::pos.Image"),
            "Product name" => trans("pos::pos.Product name"),
            "Barcode" => trans("pos::pos.Barcode"),
            "Quantity" => trans("pos::pos.Quantity"),
            "Price" => trans("pos::pos.Price"),
            "Warehouse" => trans("pos::pos.Warehouse"),
            "All_Products" => trans("pos::pos.All_Products"),
            "New_Product" => trans("pos::pos.New_Product"),
            "Search" => trans("pos::pos.Search"),
            'walk_in_customer' => trans('pos::general.walk_in_customer'),
            "Refunded" => trans("pos::pos.Refunded"),


        ];

        $inventory_integration_service = new InventoryIntegration();

        $enable_inventory_integration = $inventory_integration_service->integration_is_enabled();

        $warehouse = $enable_inventory_integration ? $inventory_integration_service->get_assigned_warehouse() : null;

        $warehouses = Warehouse::enabled()->orderBy("name")
            ->pluck("name", "id")
            ->put(0, trans("general.all_locations"))
            ->toArray();

        $item_categories = Category::enabled()->item()->pluck("name","id");
        $units = json_decode(setting('inventory.units'));

        $item_taxes = Tax::enabled()->pluck("name", "id");

        $id = auth()->user()->id;

        $default_warehouse_id = optional(CashRegister::where("user_id", $id)
        ->where("company_id", company_id())
        ->where("status", "open")
        ->first())->warehouse_id;

        if(empty($default_warehouse_id)){
            $default_warehouse_id = setting('inventory.default_warehouse');
        }

        $top_company_category = setting('company.main_company_category');

        $val = (string) setting('inventory.negative_stock', 0); // 1 = allowed negative stock, 0 = not allowed

        $enable_exhibition_integration = in_array($val, ['true', '1'],) ? "true" : "false";
        $ticket_url = setting('pos.general.contact_us');
        
        $not_allowed_negative_stock = in_array($val, ['false', '0'],) ? "true" : "false";
        $permission_keys = Permission::where("name", 'like' ,'%-pos%')->pluck("name");
        $permissions = $permission_keys->mapWithKeys(function ($key){
            return [str($key)->studly()->value() => auth()->user()->can($key)];
        });
        // return $this->response('pos::index', compact('currency', 'translations', 'enable_inventory_integration', 'warehouse', 'warehouses', "default_warehouse_id","top_company_category"));
        return $this->response('pos::index', compact('currency', 'translations', 'enable_inventory_integration', 'warehouse',  'warehouses', 'default_warehouse_id', "not_allowed_negative_stock","top_company_category","enable_exhibition_integration","ticket_url","not_allowed_negative_stock","item_categories", "item_taxes","units","permissions"));
    }
}
