<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Auth\User;
use App\Models\Banking\Account;
use App\Models\Common\Contact;
use App\Models\Setting\Category;
use App\Utilities\Modules;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Modules\Pos\Http\Requests\Settings as Request;
use Modules\Pos\Jobs\CreateUserWarehouse;
use Modules\Pos\Models\Deliverect;
use App\Services\ExhibitionDispatchesService;

class Settings extends Controller
{
    use \App\Traits\Modules;

    public function edit()
    {

        $zin = new ExhibitionDispatchesService();

        $customers = Contact::customer()
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $income_categories = Category::income()
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $expense_categories = Category::expense()
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $accounts = Account::enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $deliverectSettings = Deliverect::where('company_id', company_id())->first();

        $payment_methods = Modules::getPaymentMethods();

        $inventory_module_enabled = $this->moduleIsEnabled('inventory');

        $users_warehouses = company()->users()->with('user_warehouse')->get();

        $warehouses = $inventory_module_enabled
            ? call_user_func('\Modules\Inventory\Models\Warehouse::enabled')->pluck('name', 'id')
            : [];

        $pos_serial_number = setting('pos.general.pos_serial_number',company_id().user()->id);
        $warehouse_tacking_login = setting('pos.warehouse.warehouse_tacking_login',0);
        return view('pos::settings', compact(
            'customers',
            'income_categories',
            'expense_categories',
            'accounts',
            'payment_methods',
            'inventory_module_enabled',
            'users_warehouses',
            'warehouses',
            'deliverectSettings',
            "pos_serial_number",
            "warehouse_tacking_login"
        ));
    }

    public function update(Request $request): JsonResponse
    {
        $alias = 'pos.pos_order';

        $fields = $request->only(['number_prefix', 'number_digit', 'number_next']);
        $deliverectRequest = $request->only(['deliverect_client_id', 'deliverect_client_secret', 'deliverect_account_id', 'deliverect_location_id']);

        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }
        $alias = 'pos.warehouse';
        $fields = $request->only(['warehouse_tacking_login']);
        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }

        $alias = 'pos.general';

        $fields = $request->only([
            'cash_account_id',
            'cash_payment_method',
            'card_account_id',
            'card_payment_method',
            'guest_customer_id',
            'sale_category_id',
            'change_category_id',
            'printer_paper_size',
            'use_paper_cutter',
            'show_logo_in_receipt',
            'use_barcode_scanner',
            'validate_managers_access',
            'enable_inventory_integration',
            'enable_soft_pos',
            'deliverect_client_id',
            'deliverect_client_secret',
            'deliverect_account_id',
            'deliverect_location_id',
            'clientcode',
            'morning_shift_start',
            'morning_shift_end',
            'evening_shift_start',
            'evening_shift_end',
            "contact_us",
            "display_customer_name",
            "display_customer_tax_number",
            "display_customer_address",
            "display_sales_orders",
            "allow_cashier_to_override_sale_price_in_pos",
            'payment_transfer_payment_method',
            'payment_transfer_account_id',
            "pos_footer",
        ]);


        foreach ($fields as $key => $value) {
            setting()->set($alias . '.' . $key, $value);
        }

        setting()->save();

        // $this->assignWarehousesToSalesclerks($request);
        $this->storeDeliverectSettings($deliverectRequest);

        $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

        $response = [
            'status'   => null,
            'success'  => true,
            'error'    => false,
            'message'  => $message,
            'data'     => null,
            'redirect' => route('pos.settings.edit'),
        ];

        flash($message)->success();

        return response()->json($response);
    }

    private function assignWarehousesToSalesclerks(Request $request): void
    {
        if (!$this->moduleIsEnabled('inventory')) {
            return;
        }

        $request->collect()
            ->filter(function ($value, $key) {
                return Str::startsWith($key, 'warehouse_');
            })
            ->each(function ($value, $key) {
                $this->dispatch(new CreateUserWarehouse([
                    'company_id'   => company_id(),
                    'user_id'      => Str::after($key, 'warehouse_'),
                    'warehouse_id' => $value,
                ]));
            });
    }

    /**
     * Store Deliverect settings
     *
     * @param array $deliverectRequest
     * @return void
     */
    private function storeDeliverectSettings(array $deliverectRequest): void
    {
        try {
            $deliverect = Deliverect::updateOrCreate(
                [
                    'company_id' => company_id(),
                ],
                [
                    'client_id' => $deliverectRequest['deliverect_client_id'],
                    'client_secret' => $deliverectRequest['deliverect_client_secret'],
                    'account_id' => $deliverectRequest['deliverect_account_id'],
                    'location_id' => $deliverectRequest['deliverect_location_id'],
                    'company_id' => company_id(),
                ]
            );
        } catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
        }
    }
}
