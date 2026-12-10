<x-layouts.admin>
    <x-slot name="title">{{ trans('inventory::general.name') }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="POST" route="inventory.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.warehouses', 1) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select name="default_warehouse" label="{{ trans('inventory::warehouses.default') }}" :options="$warehouses" :selected="old('default_warehouse', setting('inventory.default_warehouse'))"/>

                        <x-form.group.toggle name="track_inventory" label="{{ trans('inventory::general.track_inventory') }}" :value="old('track_inventory', setting('inventory.track_inventory'))" not-required form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="negative_stock" label="{{ trans('inventory::general.negative_stock') }}" :value="old('negative_stock', setting('inventory.negative_stock'))" not-required form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="reorder_level_notification" label="{{ trans('inventory::items.reorder_level_notification') }}" :value="old('reorder_level_notification', setting('inventory.reorder_level_notification'))" not-required form-group-class="sm:col-span-6" />
                      
                        <x-form.group.toggle name="reorder_quantity_recommendation" label="{{ trans('inventory::items.reorder_quantity_recommendation') }}" :value="old('reorder_quantity_recommendation', setting('inventory.reorder_quantity_recommendation'))" not-required form-group-class="sm:col-span-6" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('inventory::general.barcode') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select name="barcode_type" label="{{ trans('inventory::settings.barcode_type') }}" :options="$barcode_type" :selected="old('barcode_type', setting('inventory.barcode_type'))" change="exampleBarcode"/>

                        <label class="mt-9">{{ trans('inventory::settings.example') }}</label>

                        <div class="mt-9" v-if="example_barcode == 'TYPE_CODE_128'">
                            <img src="modules/Inventory/Resources/assets/img/barcode/code_128.png" class="image-style">
                            <label>brcd123456789</label>
                        </div>
                        <div class="mt-9" v-else-if="example_barcode == 'TYPE_CODE_39'">
                            <img src="modules/Inventory/Resources/assets/img/barcode/code_39.png" class="image-style">
                            <label>brcd123456789</label>
                        </div>
                        <div class="mt-9" v-else-if="example_barcode == 'TYPE_EAN_13'">
                            <img src="modules/Inventory/Resources/assets/img/barcode/ean_13.png" class="image-style">
                            <label>123456789012</label>
                        </div>

                        <div class="sm:col-span-2 rounded-lg cursor-pointer text-center py-2 px-2">
                            <label class="cursor-pointer">
                                <div @click="form.barcode_print_template='single'">
                                    <img src="{{ asset('modules/Inventory/Resources/assets/img/barcode/print_templates/single.png') }}" class="h-60 my-3" alt="Single" />
                                    <input type="radio" name="barcode_print_template" value="single" v-model="form._barcode_print_template">
                                    {{ trans('inventory::settings.single') }}
                                </div>
                            </label>
                        </div>

                        <div class="sm:col-span-2 rounded-lg cursor-pointer text-center py-2 px-2">
                            <label class="cursor-pointer">
                                <div @click="form.barcode_print_template='double'">
                                    <img src="{{ asset('modules/Inventory/Resources/assets/img/barcode/print_templates/double.png') }}" class="h-60 my-3" alt="Double" />
                                    <input type="radio" name="barcode_print_template" value="double" v-model="form._barcode_print_template">
                                    {{ trans('inventory::settings.double') }}
                                </div>
                            </label>
                        </div>

                        <div class="sm:col-span-2 rounded-lg cursor-pointer text-center py-2 px-2">
                            <label class="cursor-pointer">
                                <div @click="form.barcode_print_template='triple'">
                                    <img src="{{ asset('modules/Inventory/Resources/assets/img/barcode/print_templates/triple.png') }}" class="h-60 my-3" alt="Triple" />
                                    <input type="radio" name="barcode_print_template" value="triple" v-model="form._barcode_print_template">
                                    {{ trans('inventory::settings.triple') }}
                                </div>
                            </label>
                        </div>

                        <x-form.input.hidden name="_barcode_print_template" :value="setting('inventory.barcode_print_template')" />

                        <x-form.group.toggle name="barcode_with_name" label="{{ trans('inventory::general.print_barcode_with_name') }}" :value="old('barcode_with_name', setting('inventory.barcode_with_name'))" not-required form-group-class="sm:col-span-6" />

                        <x-form.group.toggle name="barcode_with_price" label="{{ trans('inventory::general.print_barcode_with_price') }}" :value="old('barcode_with_price', setting('inventory.barcode_with_price'))" not-required form-group-class="sm:col-span-6" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.inventory_strategy', 1) }}" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select name="inventory_strategy" label="{{ trans('inventory::general.inventory_strategy') }}" :options="$inventory_strategy" :selected="old('inventory_strategy', setting('inventory.inventory_strategy'))"/>
                        <x-form.group.select name="inventory_strategy_type" label="{{ trans('inventory::general.inventory_strategy_type') }}" :options="$inventory_strategy_type" :selected="old('inventory_strategy_type', setting('inventory.inventory_strategy_type'))"/>
                    </x-slot>
                </x-form.section>
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.transfer_orders', 1) }}" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="transfer_order_name_prefix" label="{{ trans('inventory::settings.name.prefix') }}" value="{{ old('transfer_order_name_prefix', setting('inventory.transfer_order_name_prefix')) }}" />

                        <x-form.group.text name="transfer_order_prefix" label="{{ trans('inventory::settings.number.prefix') }}" value="{{ old('transfer_order_prefix', setting('inventory.transfer_order_prefix')) }}" />

                        <x-form.group.text name="transfer_order_digit" label="{{ trans('inventory::settings.number.digit') }}" value="{{ old('transfer_order_digit', setting('inventory.transfer_order_digit')) }}" />

                        <x-form.group.text name="transfer_order_next" label="{{ trans('inventory::settings.number.next') }}" value="{{ old('transfer_order_next', setting('inventory.transfer_order_next')) }}" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.adjustments', 1) }}" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="adjustment_prefix" label="{{ trans('inventory::settings.number.prefix') }}" value="{{ old('adjustment_prefix', setting('inventory.adjustment_prefix')) }}" />

                        <x-form.group.text name="adjustment_digit" label="{{ trans('inventory::settings.number.digit') }}" value="{{ old('adjustment_digit', setting('inventory.adjustment_digit')) }}" />

                        <x-form.group.text name="adjustment_next" label="{{ trans('inventory::settings.number.next') }}" value="{{ old('adjustment_next', setting('inventory.adjustment_next')) }}" />
                    </x-slot>
                </x-form.section>

                <div class="grid sm:grid-cols-6 mr-4">
                    <x-form.section class="sm:col-span-3 mb-14" override="class">
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('inventory::transferorders.reason') }}" description="" />
                        </x-slot>

                        <x-slot name="body">
                            <div class="sm:col-span-6">
                                @include('inventory::settings.reason')
                            </div>
                        </x-slot>
                    </x-form.section>

                    <x-form.section class="sm:col-span-3 mb-14 ml-4" override="class">
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('inventory::general.unit') }}" description="" />
                        </x-slot>

                        <x-slot name="body">
                            <div class="sm:col-span-6">
                                @include('inventory::settings.unit')
                            </div>
                        </x-slot>
                    </x-form.section>


                </div>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::settings.notifications.name', 1) }}" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.number name="notifications_expired" label="{{ trans('inventory::settings.notifications.expired') }}" value="{{ old('notifications_expired', setting('inventory.notifications_expired')) }}" />
                    </x-slot>
                </x-form.section>
                @can('update-inventory-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('stylesheet')
        <style type="text/css">
            .unit-checkbox::before {
                left: 0 !important;
                right: 0 !important;
                margin: 0 auto !important;
            }
            .unit-checkbox::after {
                left: 0 !important;
            }
        </style>
    @endpush

    @push('scripts_start')
        <script type="text/javascript">
            var unit_items = {!! json_encode($items) !!};
            var reason_items = {!! json_encode($reasons) !!};
        </script>
    @endpush

    <x-script alias="inventory" file="settings" />
</x-layouts.admin>
