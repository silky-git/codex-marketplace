<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('general.batch', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="batch" method="POST" :route="['inventory.items.update-batch', $batch->id]" :model="$batch->batch">
                <x-form.section>
                    <x-slot name="body">
                        <input type="hidden" name="item_id" value="{{ !empty($inventory_items)?$inventory_items[0]->item_id:null }}">

                        <x-form.group.select name="item_id" id="item_id" remote v-disabled="true"
                            label="{{ trans_choice('inventory::general.items', 1) }}" :options="$items"
                            remote_action="{{ route('inventory.items.index') }}" :selected="!empty($inventory_items)?$inventory_items[0]->item_id:null"
                            form-group-class="sm:col-span-3 el-select-tags-pl-38"/>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('items.billing') }}"
                            description="{{ trans('items.form_description.billing') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.checkbox name="sale_information" id="item-sale-information" :options="['sale' => trans('items.sale_information')]"
                            @input="onInformation($event, 'sale')" form-group-class="sm:col-span-3"
                            checkbox-class="sm:col-span-6" />

                        <x-form.group.checkbox name="purchase_information" id="item-purchase-information"
                            :options="['sale' => trans('items.purchase_information')]" @input="onInformation($event, 'purchase')"
                            form-group-class="sm:col-span-3" checkbox-class="sm:col-span-6" />

                        <x-form.group.text name="sale_price" label="{{ trans('items.sale_price') }}" value="{{ $batch->sale_price }}"
                            v-bind:disabled="sale_information" />

                        <x-form.group.text name="purchase_price" label="{{ trans('items.purchase_price') }}" value="{{ $batch->purchase_price }}"
                            v-bind:disabled="purchase_information"  />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">
                        <div class="sm:col-span-3">
                            <x-form.group.text name="batch_number" label="{{ trans_choice('general.batch_number', 1) }}"
                                form-group-class="sm:col-span-3 sm:row-span-2" value="{{ $batch->number }}" />
                        </div>

                        <x-form.group.date name="production_date" id="production_date" date-format="Y-m-d"
                            label="{{ trans('items.production_date') }}" not-required value="{{ !empty($inventory_items)?$inventory_items[0]->production_date:'' }}" />

                        <x-form.group.date name="expire_date" id="expire_date" date-format="Y-m-d"
                            label="{{ trans('items.expire_date') }}" value="{{ !empty($inventory_items)?$inventory_items[0]->expire_date:'' }}" not-required />

                        <x-form.group.date name="receive_date" id="receive_date" date-format="Y-m-d"
                            label="{{ trans('items.receive_date') }}" value="{{ !empty($inventory_items)?$inventory_items[0]->receive_date:'' }}" not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('inventory::general.name') }}"
                            description="{{ trans('inventory::general.description') }}" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">

                        <x-form.group.select name="unit" label="{{ trans('inventory::general.unit') }}"
                            :options="$units" :selected="!empty($inventory_items)?$inventory_items[0]->unit:''" form-group-class="sm:col-span-3" />

                        <x-form.group.text name="barcode" label="{{ trans('inventory::general.barcode') }}"
                            form-group-class="sm:col-span-3" not-required :value="!empty($inventory_items)?$inventory_items[0]->barcode:''" />

                        <div class="sm:col-span-6" style="width: 140%">
                            <div>

                                <div class="sm:col-span-6">
                                    <x-table>
                                        <x-table.thead>
                                            <x-table.tr class="flex items-center px-1">
                                                <x-table.th class="hidden w-5/12 sm:table-cell">
                                                    {{ trans_choice('inventory::general.warehouses', 1) }}
                                                    <label class="text-red-600">*</label>
                                                </x-table.th>

                                                <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                                    {{ trans('inventory::items.total_stock') }}
                                                </x-table.th>

                                                <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                                    {{ trans('inventory::items.opening_stock') }}
                                                    <label class="text-red-600">*</label>
                                                </x-table.th>

                                                <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                                    {{ trans('inventory::items.reorder_level') }}
                                                </x-table.th>

                                                <x-table.th class="w-4/12 hidden text-center sm:table-cell">
                                                    {{ trans_choice('general.vendors', 1) }}
                                                </x-table.th>

                                                <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                                                    {{ trans('inventory::items.sort_reorder_quantity') }}
                                                </x-table.th>

                                                <x-table.th class="w-5/12 hidden text-center sm:table-cell">
                                                    {{ trans('inventory::items.sort_bin_location') }}
                                                </x-table.th>

                                                <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                                </x-table.th>
                                            </x-table.tr>
                                        </x-table.thead>
                                        <x-table.tbody>
                                            <x-table.tr data-table-list
                                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group"
                                                v-for="(row, index) in form.items" ::index="index">
                                                <x-table.td class="hidden w-5/12 sm:table-cell">
                                                    <div class="flex flex-row">
                                                        <akaunting-select
                                                            class="form-element-sm d-inline-block w-9/12"
                                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)])  }}'"
                                                            :name="'items.' + index + '.warehouse_id'"
                                                            :data-field="'warehouses'"
                                                            :options="{{ json_encode($warehouses) }}"
                                                            :value="row.warehouse_id"
                                                            @interface="row.warehouse_id = $event"
                                                            @change="onWarehouseChange($event, index)"
                                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
                                                        ></akaunting-select>

                                                        <div class="w-3/12 p-3">
                                                            <label>
                                                                <input type="radio" name="items[][default_warehouse]"
                                                                    :id="'default-warehouse-' + index"
                                                                    data-item="default_warehouse" :value="'true'"
                                                                    @change="onChangeDefault(index)"
                                                                    v-model="row.default_warehouse">
                                                                {{ trans('inventory::general.default') }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </x-table.td>

                                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                                    <div class="flex flex-col relative sm:col-span-3 required"
                                                        :class="[{ 'has-error': form.errors.has('items.' + index + '.opening_stock') }]">
                                                        <input
                                                            class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                            data-item="opening_stock" name="items.' + index + '.opening_stock'"
                                                            v-model="row.opening_stock" type="text" autocomplete="off"
                                                            disabled>

                                                        @if (!setting('inventory.negatif_stock'))
                                                            <span
                                                                class="text-xs whitespace-normal invalid-feedbackblock text-red"
                                                                v-if="opening_stock_error[index] && form.errors.has('items.' + index + '.opening_stock')"
                                                                v-html="form.errors.get('items.' + index + '.opening_stock')">
                                                            </span>
                                                        @endif

                                                        <input type="hidden" class="form-element"
                                                            data-item="default_opening_stock"
                                                            name="items.' + index + '.default_opening_stock'"
                                                            v-model="row.default_opening_stock">
                                                    </div>
                                                </x-table.td>

                                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                                    <div class="relative sm:col-span-3 required">
                                                        <input
                                                            class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                            data-item="opening_stock_value" required="required"
                                                            name="items.' + index + '.opening_stock_value'"
                                                            v-model="row.opening_stock_value" type="text"
                                                            @input="onChangeOpeningStockValue(index, {{ setting('inventory.negatif_stock') }})"
                                                            autocomplete="off">
                                                    </div>

                                                    <input type="hidden" class="form-element"
                                                        data-item="default_opening_stock_value"
                                                        name="items[][default_opening_stock_value]"
                                                        v-model="row.default_opening_stock_value">
                                                </x-table.td>

                                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                                    <x-form.group.text name="items[][reorder_level]" data-item="reorder_level"
                                                        v-model="row.reorder_level" />
                                                </x-table.td>

                                                <x-table.td class="w-4/12 hidden sm:table-cell">
                                                    <div class="flex flex-row items-center">
                                                        <akaunting-select
                                                            class="form-element-sm d-inline-block w-9/12"
                                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.vendors', 1)])  }}'"
                                                            :name="'items.' + index + '.vendor_id'"
                                                            :data-field="'vendors'"
                                                            :options="{{ json_encode($vendors) }}"
                                                            :value="row.vendor_id"
                                                            @interface="row.vendor_id = $event"
                                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
                                                        ></akaunting-select>

                                                    </div>
                                                </x-table.td>

                                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                                    <div class="flex flex-col" :class="[{'has-error': form.errors.has('items.' + index + '.reorder_quantity') }]">
                                                        <input
                                                            class="form-element"
                                                            data-item="reorder_quantity"
                                                            name="items.' + index + '.reorder_quantity'"
                                                            v-model="row.reorder_quantity"
                                                            type="text"
                                                            autocomplete="off"
                                                        >
                                                        <span class="invalid-feedback block text-xs text-red whitespace-normal"
                                                            v-if="form.errors.has('items.' + index + '.reorder_quantity')"
                                                            v-html="form.errors.get('items.' + index + '.reorder_quantity')">
                                                        </span>
                                                    </div>
                                                </x-table.td>

                                                <x-table.td class="w-5/12 hidden sm:table-cell">
                                                    <akaunting-select
                                                        class="form-element-sm d-inline-block w-9/12"
                                                        :placeholder="'Select bin location'"
                                                        :name="'items.' + index + '.bin_location_id'"
                                                        :data-field="'binlocations'"
                                                        :disabled="!row.binlocations || row.binlocations.length === 0"
                                                        :options="row.binlocations? row.binlocations : []"
                                                        :value="row.default_bin_location_id"
                                                        v-model="row.default_bin_location_id"
                                                        @interface="row.bin_location_id = $event"
                                                        :no-data-text="'No bin locations'"
                                                        :no-matching-data-text="'No matching bin locations'"
                                                    ></akaunting-select>

                                                    <input class="form-control"
                                                        data-item="binlocations"
                                                        required="required"
                                                        name="items[][binlocations]"
                                                        v-model="row.binlocations"
                                                        type="hidden"
                                                        autocomplete="off">

                                                    <input type="hidden" class="form-element"
                                                        data-item="default_bin_location_id"
                                                        name="items[][default_bin_location_id]"
                                                        v-model="row.default_bin_location_id">
                                                </x-table.td>

                                                <x-table.td class="hidden w-1/12 sm:table-cell none-truncate">
                                                    <x-button type="button" @click="onDeleteItem(index)"
                                                        class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                                                        override="class">
                                                        <span
                                                            class="w-full text-lg text-gray-300 material-icons-outlined group-hover:text-gray-500">delete</span>
                                                    </x-button>
                                                </x-table.td>
                                            </x-table.tr>

                                            <x-table.tr id="addItem">
                                                <x-table.td class="hidden w-full sm:table-cell">
                                                    <x-button type="button" override="class" @click="onAddItem"
                                                        class="flex items-center justify-center w-full text-secondary"
                                                        title="{{ trans('general.add') }}">
                                                        <span
                                                            class="mr-1 text-base font-bold material-icons-outlined">add</span>
                                                        {{ trans('general.form.add', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}
                                                    </x-button>
                                                </x-table.td>
                                            </x-table.tr>
                                        </x-table.tbody>
                                    </x-table>
                                </div>
                            </div>
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.items.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var inventory_items = {!! json_encode($inventory_items) !!};;
            var barcode_type = '{{ setting('inventory.barcode_type') }}';
            let subcategories = null
            var barcode_prefix = {!! json_encode(setting('inventory.barcode_prefix')) !!};
        </script>
    @endpush

    <x-script file="inventory/batches" />
</x-layouts.admin>
