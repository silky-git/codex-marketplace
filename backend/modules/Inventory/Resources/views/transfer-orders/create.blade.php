<x-layouts.admin>
    <x-slot
        name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.transfer_orders', 1)]) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.transfer_orders', 1)]) }}"
        icon="local_shipping" route="inventory.transfer-orders.create"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="transfer-order" route="inventory.transfer-orders.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="transfer_order"
                            label="{{ trans_choice('inventory::general.transfer_orders', 1) }}" :value="old('transfer_order_name', $name)" />

                        <x-form.group.text name="transfer_order_number"
                            label="{{ trans_choice('inventory::transferorders.transfer_order_number', 1) }}"
                            :value="old('transfer_order_number', $number)" />

                        <x-form.group.date name="date" label="{{ trans('general.date') }}" icon="calendar_today"
                            value="{{ request()->get('date', Date::now()->toDateString()) }}"
                            show-date-format="{{ company_date_format() }}" date-format="Y-m-d" autocomplete="off" />

                        <x-form.group.text name="reason" label="{{ trans('inventory::transferorders.reason') }}"
                            not-required />

                        <akaunting-select class="required sm:col-span-3"
                                          :form-classes="[{ 'has-error': form.errors.get('source_warehouse_id') }]"
                                          :title="'{{ trans('inventory::transferorders.source_warehouse') }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans('inventory::transferorders.source_warehouse')]) }}'"
                                          :name="'source_warehouse_id'" :options="{{ $warehouses }}"
                                          :value="'{{ old('source_warehouse_id') }}'" @interface="form.source_warehouse_id = $event"
                                          @change="onChangeType();form.source_bin_location=''" :form-error="form.errors.get('source_warehouse_id')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">

                        </akaunting-select>

                        <akaunting-select class="sm:col-span-3" v-if="items" :class="[{ 'show': items }]" not-required
                                          :form-classes="[{ 'has-error': form.errors.get('source_bin_location') }]"
                                          :title="'{{ trans('inventory::transferorders.source_bin_location') }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans('inventory::transferorders.source_bin_location')]) }}'"
                                          :name="'source_bin_location'" :dynamic-options="options.source_bin_location"
                                          :value="'{{ old('source_bin_location') }}'"
                                          @interface="form.source_bin_location = $event"
                                          @change="onChangeBinLocationType"
                                          :form-error="form.errors.get('source_bin_location')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">

                        </akaunting-select>

                        <akaunting-select class="required sm:col-span-3" v-if="items" :class="[{ 'show': items }]"
                            :form-classes="[{ 'has-error': form.errors.get('destination_warehouse_id') }]"
                            :title="'{{ trans('inventory::transferorders.destination_warehouse') }}'"
                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans('inventory::transferorders.destination_warehouse')]) }}'"
                            :name="'destination_warehouse_id'" :dynamic-options="options.destination_warehouse"
                            :value="'{{ old('destination_warehouse_id') }}'"
                            @interface="form.destination_warehouse_id = $event"
                            @change="onChangeBinLocationDestinationType"
                            :form-error="form.errors.get('destination_warehouse_id')"
                            :no-data-text="'{{ trans('general.no_data') }}'"
                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">

                        </akaunting-select>

                        <akaunting-select class="sm:col-span-3" v-if="items" :class="[{ 'show': items }]" not-required
                                          :form-classes="[{ 'has-error': form.errors.get('destination_bin_location') }]"
                                          :title="'{{ trans('inventory::transferorders.destination_bin_location') }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans('inventory::transferorders.destination_bin_location')]) }}'"
                                          :name="'destination_bin_location'" :dynamic-options="options.destination_bin_location"
                                          :value="'{{ old('destination_bin_location') }}'"
                                          @interface="form.destination_bin_location = $event"
                                          @change="(value)=>(form.destination_bin_location=value)"
                                          :form-error="form.errors.get('destination_bin_location')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                        </akaunting-select>
                    </x-slot>
                </x-form.section>

                <x-form.section v-if="items">
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.items', 2) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-table>
                                <x-table.thead>
                                    <x-table.tr class="flex items-center px-1">
                                        <x-table.th class="w-5/12 hidden sm:table-cell">
                                            {{ trans_choice('general.items', 1) }}
                                        </x-table.th>

                                        <x-table.th class="w-5/12 hidden sm:table-cell">
                                            {{ trans_choice('general.batch', 1) }}
                                        </x-table.th>

                                        <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                                            {{ trans('inventory::transferorders.item_quantity') }}
                                        </x-table.th>

                                        <x-table.th class="w-4/12 hidden text-center sm:table-cell">
                                            {{ trans('inventory::transferorders.transfer_quantity') }}
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>

                                <x-table.tbody>
                                    <x-table.tr data-table-list
                                        class="relative flex items-center border-b hover:bg-gray-100 px-1 group"
                                        v-for="(row, index) in form.items" ::index="index">
                                        <x-table.td class="w-5/12 hidden sm:table-cell">
                                            <akaunting-select class="sm:col-span-12" :class="[{ 'show': items }]"
                                                :form-classes="[{ 'has-error': form.errors.get('item') }]"
                                                :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.items', 1)]) }}'"
                                                name="items[][item_id]" :dynamic-options="options.item_id"
                                                :value="'{{ old('item_id') }}'" @interface="row.item_id = $event"
                                                @change="onChangeItemQuantity(index)"
                                                :form-error="form.errors.get('item_id')"
                                                :no-data-text="'{{ trans('general.no_data') }}'"
                                                :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                            </akaunting-select>

                                        </x-table.td>

                                        <x-table.td class="w-5/12 hidden sm:table-cell">
                                            <akaunting-select class="sm:col-span-12"
                                                :form-classes="[{ 'has-error': form.errors.get('item') }]"
                                                :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.batches', 1)]) }}'"
                                                name="items[][batch_id]" :dynamic-options="options.batch_id"
                                                @interface="row.batch_id = $event"
                                                :no-data-text="'{{ trans('general.no_data') }}'"
                                                :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                            </akaunting-select>

                                        </x-table.td>

                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                            <x-form.group.text name="items[][item_quantity]" disabled
                                                data-item="item_quantity" v-model="row.item_quantity" />
                                        </x-table.td>

                                        <x-table.td class="w-3/12 hidden sm:table-cell">
                                            <div class="flex flex-col">
                                                <input value="" class="form-element" data-item="transfer_quantity"
                                                    required="required" name="items.' + index + '.transfer_quantity'"
                                                    v-model="row.transfer_quantity" type="text" autocomplete="off"
                                                    @input="onChangeQuantity(index)">

                                                <span class="invalid-feedback block text-xs text-red whitespace-normal"
                                                    v-if="transfer_button"
                                                    v-if="form.errors.has('items.' + index + '.transfer_quantity')"
                                                    v-html="form.errors.get('items.' + index + '.transfer_quantity')">
                                                </span>
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="w-1/12 hidden sm:table-cell none-truncate" override="class">
                                            <x-button type="button" @click="onDeleteItem(index)"
                                                class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                                                override="class">
                                                <span
                                                    class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
                                            </x-button>
                                        </x-table.td>
                                    </x-table.tr>

                                    <x-table.tr id="addItem">
                                        <x-table.td class="w-full hidden sm:table-cell">
                                            <x-button type="button" override="class" @click="onAddItem"
                                                class="w-full text-secondary flex items-center justify-center"
                                                title="{{ trans('general.add') }}">
                                                <span
                                                    class="material-icons-outlined text-base font-bold mr-1">add</span>
                                                {{ trans('general.form.add', ['field' => trans_choice('general.items', 1)]) }}
                                            </x-button>
                                        </x-table.td>
                                    </x-table.tr>
                                </x-table.tbody>
                            </x-table>
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <div v-if="! transfer_button">
                            <x-form.buttons cancel-route="inventory.transfer-orders.index" />
                        </div>
                        <div v-else>
                            <div class="flex items-center justify-end sm:col-span-6">
                                <x-link href="{{ route('inventory.transfer-orders.index') }}"
                                    class="px-6 py-1.5 hover:bg-gray-200 rounded-lg ltr:mr-2 rtl:ml-2" override="class">
                                    {{ trans('general.cancel') }}
                                </x-link>

                                <x-button type="submit"
                                    class="relative flex items-center justify-center bg-green hover:bg-green-700 text-white px-6 py-1.5 text-base rounded-lg disabled:bg-green-100"
                                    disabled override="class">
                                    <span :class="[{ 'opacity-0': form.loading }]">
                                        {{ trans('general.save') }}
                                    </span>
                                </x-button>
                            </div>
                        </div>
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var negative_stock = '{{ setting('inventory.negative_stock') }}'
            var variant_items = false;
        </script>
    @endpush

    <x-script alias="inventory" file="transfer_orders" />
</x-layouts.admin>
