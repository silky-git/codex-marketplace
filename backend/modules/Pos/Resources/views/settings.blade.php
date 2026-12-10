<x-layouts.admin>
    <x-slot name="title">
        {{ trans('pos::general.name') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="pos.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" description="{{ trans('pos::settings.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="number_prefix" label="{{ trans('pos::settings.order.prefix') }}"  value="{{ setting('pos.pos_order.number_prefix') }}" not-required />

                        <x-form.group.text name="number_digit" label="{{ trans('pos::settings.order.digit') }}"  value="{{ setting('pos.pos_order.number_digit') }}" not-required />

                        <x-form.group.text name="number_next" label="{{ trans('pos::settings.order.next') }}" value="{{ setting('pos.pos_order.number_next') }}" not-required />

                        <x-form.group.text disabled name="pos_serial_number" label="{{ trans('pos::settings.pos_serial_number') }}" value="{{ $pos_serial_number }}" not-required />

                        <x-form.group.textarea name="pos_footer" label="{{ trans('pos::settings.pos_invoice_footer') }}" value="{{ setting('pos.general.pos_footer') }}" not-required />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.cash.payments_by_cash') }}" description="{{ trans('pos::settings.form_description.payments_by_cash') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.account name="cash_account_id" :selected="setting('pos.general.cash_account_id')" />

                        <x-form.group.payment-method name="cash_payment_method" :selected="setting('pos.general.cash_payment_method')" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.card.payments_by_card') }}" description="{{ trans('pos::settings.form_description.payments_by_card') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.account name="card_account_id" :selected="setting('pos.general.card_account_id')" />

                        <x-form.group.payment-method name="card_payment_method" :selected="setting('pos.general.card_payment_method')" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.bank_transfer.name') }}" description="{{ trans('pos::settings.bank_transfer.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.account name="payment_transfer_account_id" :selected="setting('pos.general.payment_transfer_account_id')" />
                        <x-form.group.payment-method name="payment_transfer_payment_method" :selected="setting('pos.general.payment_transfer_payment_method')" />
                    </x-slot>
                </x-form.section>

                {{-- Shit periods section --}}
                {{-- TODO: Uncomment this for making shift periods dynamic  --}}
                {{-- <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.shift.title') }}" description="{{ trans('pos::settings.shift.description') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.time name="morning_shift_start" label="{{ trans('pos::settings.shift.morning') }} {{ trans('pos::settings.shift.start') }}" value="{{ setting('pos.general.morning_shift_start') }}"  not-required />
                        <x-form.group.time name="morning_shift_end" label="{{ trans('pos::settings.shift.morning') }} {{ trans('pos::settings.shift.end') }}" value="{{ setting('pos.general.morning_shift_end') }}" not-required />

                        <x-form.group.time name="evening_shift_start" label="{{ trans('pos::settings.shift.evening') }} {{ trans('pos::settings.shift.start') }}" value="{{ setting('pos.general.evening_shift_start') }}" not-required />
                        <x-form.group.time name="evening_shift_end" label="{{ trans('pos::settings.shift.evening') }} {{ trans('pos::settings.shift.end') }}" value="{{ setting('pos.general.evening_shift_end') }}" not-required />

                    </x-slot>
                </x-form.section> --}}

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.contact_us') }}" description="{{ trans('pos::settings.send_the_ticket_us') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="contact_us" label="{{ trans('pos::settings.contact_us') }}"  value="{{ setting('pos.general.contact_us') }}" not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.deliverect.deliverect') }}" description="{{ trans('pos::settings.deliverect.deliverect_settings') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="deliverect_client_id" label="{{ trans('pos::settings.deliverect.client_id') }}"  value="{{ setting('pos.general.deliverect_client_id') }}" not-required />
                        <x-form.group.text name="deliverect_client_secret" label="{{ trans('pos::settings.deliverect.client_secret') }}"  value="{{ setting('pos.general.deliverect_client_secret') }}" not-required />
                        <x-form.group.text name="deliverect_account_id" label="{{ trans('pos::settings.deliverect.account_id') }}"  value="{{ optional($deliverectSettings)->account_id }}" not-required />
                        <x-form.group.text name="deliverect_location_id" label="{{ trans('pos::settings.deliverect.location_id') }}"  value="{{ optional($deliverectSettings)->location_id }}" not-required />
                        <x-form.group.text name="deliverect_external_location_id" label="{{ trans('pos::settings.deliverect.external_location_id') }}"  value="{{ optional($deliverectSettings)->external_location_id }}" not-required />
                        <x-form.group.textarea name="deliverect_create_order_webhook_url" label="{{ trans('pos::settings.deliverect.deliverect_register_pos_url') }}" value="{{ route('deliverect-register-pos', ['ENCRYPTED_TENANT_ID' => encrypt(company_id())]) }}" readonly="{{true}}"  not-required />
                        <x-form.group.textarea name="deliverect_sync_products_webhook_url" label="{{ trans('pos::settings.deliverect.deliverect_sync_products_webhook_url') }}" value="{{ route('deliverect-sync-products', ['ENCRYPTED_TENANT_ID' => encrypt(company_id())]) }}" readonly="{{true}}" not-required />
                        <x-form.group.textarea name="deliverect_create_order_webhook_url" label="{{ trans('pos::settings.deliverect.deliverect_create_order_webhook_url') }}" value="{{ route('deliverect-order', ['ENCRYPTED_TENANT_ID' => encrypt(company_id())]) }}" readonly="{{true}}"  not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.general.other') }}" description="{{ trans('pos::settings.form_description.other') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="clientcode" label="{{ trans('pos::settings.stcpay.clientcode') }}"  value="{{ setting('pos.general.clientcode') }}" not-required />

                        {{--                        <x-form.group.contact type="customer" name="guest_customer_id" :label="trans('pos::settings.general.guest_customer')" :selected="setting('pos.general.guest_customer_id')" />--}}
                        <x-form.group.select remote name="guest_customer_id" label="{{ trans('pos::settings.general.guest_customer') }}" :options="$customers" :selected="setting('pos.general.guest_customer_id')" remote_action="{{ route('customers.index'). '?search=enabled:1' }}" sort-options="false" />

                        {{--                        <x-form.group.category type="income" name="sale_category_id2" :label="trans('pos::settings.general.sale_category')" :selected="setting('pos.general.sale_category_id')" />--}}
                        <x-form.group.select remote name="sale_category_id" label="{{ trans('pos::settings.general.sale_category') }}" :options="$income_categories" :selected="setting('pos.general.sale_category_id')" remote_action="{{ route('categories.index'). '?search=type:income enabled:1' }}" sort-options="false" />

                        <x-form.group.select remote name="change_category_id" label="{{ trans('pos::settings.general.change_category') }}" :options="$expense_categories" :selected="setting('pos.general.change_category_id')" remote_action="{{ route('categories.index'). '?search=type:expense enabled:1' }}" sort-options="false" />

                        {{--                        TODO: use translation strings--}}
                        @php($paper_sizes = ['57' => '57mm (2 1/4")', '80' => '80mm (3 1/8")'])
                        <x-form.group.select name="printer_paper_size" label="{{ trans('pos::settings.general.printer_paper_size') }}" :options="$paper_sizes" :selected="setting('pos.general.printer_paper_size')" />

                        <x-form.group.toggle name="use_paper_cutter" label="{{ trans('pos::settings.general.use_paper_cutter') }}" :value="setting('pos.general.use_paper_cutter')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="show_logo_in_receipt" label="{{ trans('pos::settings.general.show_logo_in_receipt') }}" :value="setting('pos.general.show_logo_in_receipt')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="use_barcode_scanner" label="{{ trans('pos::settings.general.use_barcode_scanner') }}" :value="setting('pos.general.use_barcode_scanner')" form-group-class="sm:col-span-6" />

                        @if( user()->hasRole(['admin', 'manager']) )
                            <x-form.group.toggle name="validate_managers_access" label="{{ trans('pos::settings.general.validate_managers_access') }}" :value="setting('pos.general.validate_managers_access')" form-group-class="sm:col-span-6" />
                        @endif

                        <x-form.group.toggle name="enable_soft_pos" label="{{ trans('pos::settings.general.enable_soft_pos') }}" :value="setting('pos.general.enable_soft_pos')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="display_customer_name" label="{{ trans('pos::settings.general.display_customer_name') }}" :value="setting('pos.general.display_customer_name')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="display_customer_address" label="{{ trans('pos::settings.general.display_customer_address') }}" :value="setting('pos.general.display_customer_address')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="display_customer_tax_number" label="{{ trans('pos::settings.general.display_customer_tax_number') }}" :value="setting('pos.general.display_customer_tax_number')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="display_sales_orders" label="{{ trans('pos::settings.general.display_sales_orders') }}" :value="setting('pos.general.display_sales_orders')" form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="allow_cashier_to_override_sale_price_in_pos" label="{{ trans('pos::settings.general.allow_cashier_to_override_sale_price_in_pos') }}" :value="setting('pos.general.allow_cashier_to_override_sale_price_in_pos')" form-group-class="sm:col-span-6" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pos::settings.warehouse.title') }}" description="{{ trans('pos::settings.warehouse.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.toggle name="warehouse_tacking_login" label="{{ trans('pos::settings.warehouse.tacking_login') }}" :value="setting('pos.warehouse.warehouse_tacking_login')" form-group-class="sm:col-span-6" />
                    </x-slot>
                </x-form.section>

{{--                @if($inventory_module_enabled)--}}
{{--                <x-form.section>--}}
{{--                    <x-slot name="head">--}}
{{--                        <x-form.section.head title="{{ trans('pos::settings.general.inventory_integration') }}" description="{{ trans('pos::settings.form_description.inventory_integration') }}" />--}}
{{--                    </x-slot>--}}

{{--                    <x-slot name="body">--}}
{{--                        <x-form.group.toggle name="enable_inventory_integration" label="{{ trans('pos::settings.general.enable_inventory_integration') }}" :value="setting('pos.general.enable_inventory_integration')" form-group-class="sm:col-span-6" />--}}
{{--                    </x-slot>--}}
{{--                </x-form.section>--}}
{{--                @endif--}}

                @can('update-pos-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script alias="pos" folder="" file="settings" />
</x-layouts.admin>
{{--
<template v-if="form.enable_inventory_integration === '1' || form.enable_inventory_integration === 1">
    {!! Form::label('table_users_warehouses', trans('pos::settings.inventory.assign_warehouses_to_salesclerks'), ['class' => 'form-control-label col-12']) !!}
    <div class="table-responsive">
        <table class="table table-flush table-hover" id="tbl-items">
            <thead class="thead-light">
            <tr class="row table-head-line">
                <th class="col-xs-6 col-sm-6">{{ trans_choice('general.users', 1) }}</th>
                <th class="col-xs-6 col-sm-6">{{ trans_choice('inventory::general.warehouses', 1) }}</th>
            </tr>
            </thead>
            <tbody>
                @foreach($users_warehouses as $user_warehouse)
                    <tr class="row align-items-center border-top-1">
                        <td class="col-xs-6 col-sm-6">{{ $user_warehouse->name }}</td>
                        <td class="col-xs-6 col-sm-6">
                            {{ Form::selectGroup(
                                'warehouse_' . $user_warehouse->id,
                                '',
                                'warehouse',
                                $warehouses,
                                optional($user_warehouse->user_warehouse)->warehouse_id ?? setting('inventory.default_warehouse', 1),
                                [],
                                'col-12 mb-0'
                            ) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</template>
--}}
