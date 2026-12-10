<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('warehouse::binLocations.name', 2)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container id="warehouse-options" class="lg:w-full">
            <div class="border-b-2 border-gray-200 pb-2 mt-4">
                <h2 class="lg:text-lg font-medium text-black capitalize">
                    {{ $item->name ?? '' }}
                </h2>
            </div>
            <x-form id="item" method="POST" :route="['warehouse.items-bin-locations.update']" :model="$item">
                <input type="hidden" name="inventory_item_id" value="{{ $item->id }}">
                <x-form.section>
                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-table>
                                <x-table.thead>
                                    <x-table.tr class="flex items-center px-1">
                                        <x-table.th class="hidden w-4/12 sm:table-cell">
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

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans_choice('warehouse::binLocations.name', 1) }}
                                            <label class="text-red-600">*</label>
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>
                                <x-table.tbody>

                                    <x-table.tr class="relative flex items-center px-1 border-b hover:bg-gray-100 group"
                                        v-for="(row, index) in form.items" v-bind:index="index">
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <div class="flex flex-row">
                                                <akaunting-select class="w-9/12 form-element-sm d-inline-block"
                                                    :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}'"
                                                    :name="'items.' + index + '.warehouse_id'" :options="warehouses"
                                                    :value="row.warehouse_id" @change="changedWarehouse(index)"
                                                    @interface="row.warehouse_id = $event">
                                                </akaunting-select>

                                                <div class="w-3/12 p-3">
                                                    <label>
                                                        <input type="radio" name="items[][default_warehouse]" disabled
                                                            :id="'default-warehouse-' + index"
                                                            data-item="default_warehouse"
                                                            :checked="row.default_warehouse">
                                                        {{ trans('inventory::general.default') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </x-table.td>


                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div class="relative flex flex-col sm:col-span-3 required"
                                                :class="[{ 'has-error': form.errors.has('items.' + index + '.item_quantity') }]">
                                                <div>
                                                    <input
                                                        class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="opening_stock"
                                                        name="items.' + index + '.opening_stock'"
                                                        v-model="row.opening_stock" type="text" autocomplete="off"
                                                        disabled>
                                                </div>
                                                <!---->

                                                @if (!setting('inventory.negatif_stock'))
                                                    <span
                                                        class="text-xs whitespace-normal invalid-feedbackblock text-red"
                                                        v-if="form.errors.has('items.' + index + '.item_quantity')"
                                                        v-html="form.errors.get('items.' + index + '.item_quantity')">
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
                                                <div>
                                                    <input
                                                        class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="opening_stock_value" required="required"
                                                        name="items.' + index + '.opening_stock_value'"
                                                        v-model="row.opening_stock_value" type="number"
                                                        autocomplete="off" disabled>
                                                </div>
                                                <!---->
                                            </div>

                                            <input type="hidden" class="form-element"
                                                data-item="default_opening_stock_value"
                                                name="items[][default_opening_stock_value]"
                                                v-model="row.default_opening_stock_value">
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <x-form.group.text name="items[][reorder_level]" data-item="reorder_level"
                                                v-model="row.reorder_level" disabled />
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div class="flex">
                                                <select
                                                    :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::general.bin_locations', 1)]) }}'"
                                                    :name="'items.' + index + '.binlocation_ids'" multiple
                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                    :class="[{
                                                        'has-error': form.errors.has('items.' + index +
                                                            '.binlocation_ids')
                                                    }]"
                                                    :form-error="form.errors.get('items.' + index + '.binlocation_ids')"
                                                    v-model="row.binlocation_ids"
                                                    >
                                                    <option v-for="(opt, opt_index) in row.binlocations"
                                                        ::key="opt_index" :value="opt.id"
                                                        >
                                                        @{{ opt.title }}
                                                    </option>
                                                </select>
                                                {{-- <akaunting-select class="w-full form-element-sm d-inline-block"
                                                    :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::general.bin_locations', 1)]) }}'"
                                                    :name="'items.' + index + '.binlocation_ids'"
                                                    :dynamic-options="row.binlocations" 
                                                    :multiple="true"
                                                    :value="row.binlocation_ids"
                                                    :class="[{ 'has-error': form.errors.has('items.' + index + '.binlocation_ids') }]"
                                                    :form-error="form.errors.get('items.' + index + '.binlocation_ids')"
                                                    @change="(event) => { row.binlocation_ids = event }">
                                                </akaunting-select> --}}
                                            </div>
                                        </x-table.td>
                                    </x-table.tr>
                                </x-table.tbody>
                            </x-table>
                        </div>
                    </x-slot>
                </x-form.section>

                @can('update-inventory-items')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="inventory.items.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>

            {{-- Hidden --}}
            <input type="hidden" id="warehouses" value="{{ json_encode($warehouses) }}">
            <input type="hidden" id="inventory_items" value="{{ json_encode($inventory_items) }}">
            <input type="hidden" id="barcode_type" value="{{ setting('inventory.barcode_type') }}">
            <input type="hidden" id="bin_locations" value="{{ json_encode($binLocations) }}">
            <input type="hidden" id="active_bins_items" value="{{ json_encode($active_bins_items) }}">
            <input type="hidden" id="text_can_not_negative"
                value="{{ trans('inventory::items.can_not_be_negative') }}">
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script src="{{ asset('public/js/modules/Warehouse/items-bin-location.min.js') }}"></script>
    @endpush

</x-layouts.admin>
