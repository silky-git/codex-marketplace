<x-table class="w-full ">
    <x-table.thead>
        <x-table.tr class="flex items-center w-full">
            <x-table.th class="w-2/12 hidden sm:table-cell">
                {{ trans_choice('inventory::general.warehouses', 1) }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-1/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('inventory::items.opening_stock') }}">
                    {{ trans('inventory::items.sort_opening_stock') }}
                    <label class="text-red-600">*</label>
                </x-tooltip>
            </x-table.th>

            <x-table.th class="w-1/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('inventory::items.reorder_level') }}">
                    {{ trans('inventory::items.sort_reorder_level') }}
                </x-tooltip>
            </x-table.th>

            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('general.vendor') }}">
                    Reorder Type
                </x-tooltip>
            </x-table.th>
            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('general.vendor') }}">
                    Vendor/Warehouse
                </x-tooltip>
            </x-table.th>

            <x-table.th class="w-1/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('inventory::items.sort_reorder_quantity') }}">
                    {{ trans('inventory::items.sort_reorder_quantity') }}
                </x-tooltip>
            </x-table.th>

            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('inventory::items.bin_location') }}">
                    {{ trans('inventory::items.sort_bin_location') }}
                </x-tooltip>
            </x-table.th>
            <x-table.th class="w-1/12 hidden text-center sm:table-cell">

            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr data-table-list class="relative w-full flex items-center border-b hover:bg-gray-100 px-1 group"
            v-for="(row, index) in form.items" ::index="index">
            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-col w-10/12">
                    <div class="flex flex-row items-center">
                        <akaunting-select class="form-element-sm d-inline-block w-9/12 required"
                            :form-classes="[{ 'has-error': form.errors.has('items.' + index + '.warehouse_id') }]"
                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}'"
                            :name="'items.' + index + '.warehouse_id'" :data-field="'warehouses'"
                            :options="{{ json_encode($warehouses) }}"
                            :value="'{{ setting('inventory.default_warehouse') }}'"
                            @interface="row.warehouse_id = $event" @change="onWarehouseChange($event, index)"
                            :no-data-text="'{{ trans('general.no_data') }}'"
                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"></akaunting-select>

                        <div class="w-2/12 px-1 py-3 text-xs">
                            <label>
                                <input type="radio" name="items[][default_warehouse]" :id="'default-warehouse-' + index"
                                    data-item="default_warehouse" :value="'true'" @change="onChangeDefault(index)"
                                    v-model="row.default_warehouse">
                                {{ trans('inventory::general.default') }}
                            </label>
                        </div>
                    </div>
                    <span class="invalid-feedback block text-xs text-red whitespace-normal mt-1"
                        v-if="form.errors.has('items.' + index + '.warehouse_id')"
                        v-html="form.errors.get('items.' + index + '.warehouse_id')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-1/12 hidden sm:table-cell">
                <div class="flex flex-col"
                    :class="[{ 'has-error': form.errors.has('items.' + index + '.opening_stock') }]">
                    <x-form.group.text name="items[][opening_stock]" data-item="opening_stock"
                        v-model="row.opening_stock" />
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('items.' + index + '.opening_stock')"
                        v-html="form.errors.get('items.' + index + '.opening_stock')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-1/12 hidden sm:table-cell">
                <x-form.group.text name="items[][reorder_level]" data-item="reorder_level"
                    v-model="row.reorder_level" />
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-row items-center">
                    <akaunting-select class="form-element-sm d-inline-block w-full" :placeholder="'Reorder Type'"
                        :name="'items.' + index + '.reorder_type'" :data-field="'reorder_type'" :options="{
                            'warehouse': 'warehouse',
                            'vendor': 'vendor'
                        }" @interface="form.items[index].reorder_type = $event"
                        @change="onChangereorder_type($event, index)" :no-data-text="'{{ trans('general.no_data') }}'"
                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                    </akaunting-select>
                </div>
            </x-table.td>
            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-row items-center">
                    <akaunting-select v-if="form.items[index].reorder_type === 'warehouse'"
                        class="form-element-sm d-inline-block w-full"
                        :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}'"
                        :name="'items.' + index + '.reorder_warehouse_id'" :data-field="'reorder_warehouse_id'"
                        :options="{{ json_encode($warehouses) }}" :value="form.items[index].reorder_warehouse_id"
                        @change="form.items[index].reorder_warehouse_id = $event"
                        :no-data-text="'{{ trans('general.no_data') }}'"
                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                    </akaunting-select>
                </div>
                <akaunting-select v-if="form.items[index].reorder_type !== 'warehouse'"
                    :disabled="form.items[index].reorder_type !== 'vendor'"
                    class="form-element-sm d-inline-block w-full"
                    :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.vendors', 1)]) }}'"
                    :name="'items.' + index + '.vendor_id'" :data-field="'vendor_id'"
                    :options="{{ json_encode($vendors) }}" :value="form.items[index].vendor_id"
                    @change="form.items[index].vendor_id = $event" :no-data-text="'{{ trans('general.no_data') }}'"
                    :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                </akaunting-select>

            </x-table.td>

            <x-table.td class="w-1/12 hidden sm:table-cell">
                <div class="flex flex-col"
                    :class="[{ 'has-error': form.errors.has('items.' + index + '.reorder_quantity') }]">
                    <x-form.group.text name="items[][reorder_quantity]" data-item="reorder_quantity"
                        v-model="row.reorder_quantity" />
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('items.' + index + '.reorder_quantity')"
                        v-html="form.errors.get('items.' + index + '.reorder_quantity')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell">
                <akaunting-select class="form-element-sm d-inline-block w-full" :placeholder="'Select bin location'"
                    :name="'items.' + index + '.bin_location_id'" :data-field="'binlocations'"
                    :disabled="!row.binlocations || row.binlocations.length === 0"
                    :options="row.binlocations ? row.binlocations : []" v-model="row.bin_location_id"
                    @interface="row.bin_location_id = $event" :no-data-text="'No bin locations'"
                    :no-matching-data-text="'No matching bin locations'"></akaunting-select>

                <input class="form-control" data-item="binlocations" required="required" name="items[][binlocations]"
                    v-model="row.binlocations" type="hidden" autocomplete="off">


                <input class="form-control" data-item="bin_location_id" required="required"
                    name="items[][bin_location_id]" v-model="row.bin_location_id" type="hidden" autocomplete="off">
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
                    class="w-full text-secondary flex items-center justify-center" title="{{ trans('general.add') }}">
                    <span class="material-icons-outlined text-base font-bold mr-1">add</span>
                    {{ trans('general.form.add', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}
                </x-button>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>