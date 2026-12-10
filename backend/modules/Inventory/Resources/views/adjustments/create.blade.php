<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.adjustments', 1)]) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.adjustments', 1)]) }}"
        icon="rule"
        route="inventory.adjustments.create"
    ></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="adjustment" route="inventory.adjustments.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="adjustment_number" label="{{ trans('inventory::adjustments.adjustment_number') }}" :value="$adjustment_number"/>

                        <x-form.group.date name="date" label="{{ trans('general.date') }}" icon="calendar_today" value="{{ request()->get('date', Date::now()->toDateString()) }}" show-date-format="{{ company_date_format() }}" date-format="Y-m-d" autocomplete="off" />

                        <akaunting-select
                            class="required sm:col-span-3"
                            :form-classes="[{'has-error': form.errors.get('warehouse_id') }]"
                            :title="'{{ trans_choice('inventory::general.warehouses',1) }}'"
                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses',1)]) }}'"
                            :name="'warehouse_id'"
                            :options="{{ $warehouses }}"
                            :value="'{{ old('warehouse_id') }}'"
                            @interface="form.warehouse_id = $event"
                            @change="onChangeType()"
                            :form-error="form.errors.get('warehouse_id')"
                            :no-data-text="'{{ trans('general.no_data') }}'"
                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
                        ></akaunting-select>

                        <akaunting-select class="sm:col-span-3" v-if="items" :class="[{ 'show': items }]" not-required
                                          :form-classes="[{ 'has-error': form.errors.get('bin_location') }]"
                                          :title="'{{ trans_choice('inventory::general.bin_location',1) }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.bin_location',1)]) }}'"
                                          :name="'bin_location'" :dynamic-options="options.bin_location"
                                          :value="'{{ old('bin_location') }}'"
                                          @interface="form.bin_location = $event"
                                          @change="onChangeBinLocationType"
                                          :form-error="form.errors.get('bin_location')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">

                        </akaunting-select>

                        <akaunting-select
                            class="sm:col-span-3" v-if="items" :class="[{ 'show': items }]" not-required
                            :form-classes="[{'has-error': form.errors.get('to_warehouse_id') }]"
                            :title="'{{ trans_choice('inventory::transferorders.destination_warehouse',1) }}'"
                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::transferorders.destination_warehouse',1)]) }}'"
                            :name="'to_warehouse_id'"
                            :dynamic-options="options.to_warehouses"
                            :value="'{{ old('to_warehouse_id') }}'"
                            @interface="form.to_warehouse_id = $event"
                            @change="onDistinationWarehouseChange"
                            :form-error="form.errors.get('to_warehouse_id')"
                            :no-data-text="'{{ trans('general.no_data') }}'"
                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
                        ></akaunting-select>

                        <akaunting-select class="sm:col-span-3" v-if="items" :class="[{ 'show': items }]" not-required
                                          :form-classes="[{ 'has-error': form.errors.get('to_bin_location') }]"
                                          :title="'{{ trans('inventory::transferorders.destination_bin_location') }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans('inventory::transferorders.destination_bin_location')]) }}'"
                                          :name="'to_bin_location'" :dynamic-options="options.to_bin_location"
                                          :value="'{{ old('to_bin_location') }}'"
                                          @interface="form.to_bin_location = $event"
{{--                                          @change=""--}}
                                          :form-error="form.errors.get('to_bin_location')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">

                        </akaunting-select>

                        <x-form.group.select name="reason" label="{{ trans('inventory::transferorders.reason') }}" :options="$reasons" form-group-class="sm:col-span-3" />

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required/>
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
                                        <x-table.th class="w-3/12 hidden sm:table-cell">
                                            {{ trans_choice('general.items', 1) }}
                                        </x-table.th>

                                        <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                                            {{ trans('inventory::transferorders.item_quantity') }}
                                        </x-table.th>

                                        <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                                            {{ trans('inventory::adjustments.adjusted_quantity') }}
                                        </x-table.th>

                                        <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                                            {{ trans('inventory::adjustments.new_quantity') }}
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>

                                <x-table.tbody>
                                    @include('inventory::adjustments.items')

                                    <x-table.tr id="addItem">
                                        <x-table.td class="w-full hidden sm:table-cell">
                                            <x-button type="button" override="class" @click="onAddItem" class="w-full text-secondary flex items-center justify-center" title="{{ trans('general.add') }}">
                                                <span class="material-icons-outlined text-base font-bold mr-1">add</span>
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
                        <div v-if="! adjustment_button">
                            <x-form.buttons cancel-route="inventory.adjustments.index" />
                        </div>
                        <div v-else>
                            <div class="flex items-center justify-end sm:col-span-6">
                                <x-link href="{{ route('inventory.adjustments.index') }}" class="px-6 py-1.5 hover:bg-gray-200 rounded-lg ltr:mr-2 rtl:ml-2" override="class">
                                    {{ trans('general.cancel') }}
                                </x-link>

                                <x-button
                                    type="submit"
                                    class="relative flex items-center justify-center bg-green hover:bg-green-700 text-white px-6 py-1.5 text-base rounded-lg disabled:bg-green-100"
                                    disabled
                                    override="class"
                                >
                                    <span :class="[{'opacity-0': form.loading}]">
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
            var warehouses = {!! json_encode($warehouses) !!}
        </script>
    @endpush

    <x-script alias="inventory" file="adjustments" />
</x-layouts.admin>

