<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('general.items', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container class="lg:w-full">
            <x-form id="item" method="PATCH" :route="['inventory.items.update', $item->id]" :model="$item">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{!! trans('items.form_description.general', ['url' => route('apps.app.show', 'inventory')]) !!}" />
                    </x-slot>

                    <x-slot name="body">
                        @unless ($companyIsVendor)
                            <x-form.group.radio name="type" label="{{ trans_choice('general.types', 1) }}"
                                :options="[
                                    'product' => trans_choice('general.products', 1),
                                    'service' => trans_choice('general.services', 1),
                                ]" checked="{{ $item->type }}" @input="onType($event)" />
                        @endunless

                        <div class="grid sm:col-span-3 gap-x-8 gap-y-6">
                            <x-form.group.lang-text name="name" label="{{ trans('general.name') }}"
                                :value="$item->getTranslations('name')" />

                            @if ($companyIsVendor)
                                {{-- Vendor categories --}}
                                <div class="flex flex-row space-x-2">
                                    <div class="basis-1/2">
                                        <akaunting-select class="required"
                                            :form-classes="[{ 'has-error': form.errors.get('parent_category_id') }]"
                                            :title="'{{ trans_choice('general.main_categories', 1) }}'"
                                            :name="'parent_category_id'" :options="{{ $marketplaceParentCategories }}"
                                            :value="'{{ optional($parentMarketplaceCategory)->id }}'"
                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.main_categories', 1)]) }}'"
                                            @interface="form.parent_category_id = $event"
                                            @change="onChangeParentCategory('{{ route('marketplace.subcategories', '') }}')"
                                            :form-error="form.errors.get('parent_category_id')"
                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                        </akaunting-select>
                                    </div>

                                    <div class="basis-1/2">
                                        <akaunting-select class="required"
                                            :form-classes="[{ 'has-error': form.errors.get('marketplace_category_id') }]"
                                            :title="'{{ trans_choice('general.sub_categories', 1) }}'"
                                            :name="'marketplace_category_id'" :options="subcategories"
                                            :value="'{{ optional($marketplaceCategory)->id }}'"
                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.sub_categories', 1)]) }}'"
                                            @interface="form.marketplace_category_id = $event"
                                            :form-error="form.errors.get('marketplace_category_id')"
                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                        </akaunting-select>
                                    </div>
                                </div>
                            @else
                                {{-- Business categories --}}
                                <x-form.group.category type="item" not-required />
                            @endif
                        </div>

                        <div class="sm:col-span-3">
                            <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                        </div>

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}"
                            not-required />

                            <x-form.group.textarea name="short_description" label="{{ trans('general.short_description') }}"
                            not-required />

                        @if (isVendor())
                            <x-form.group.number name="minimum_quantity"
                                label="{{ trans('items.minimum_quantity') }}" />

                            <x-form.group.number name="maximum_quantity"
                                label="{{ trans('items.maximum_quantity') }}" />
                        @endif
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

                        <x-form.group.text name="sale_price" label="{{ trans('items.sale_price') }}"
                            v-bind:disabled="sale_information" />

                        <x-form.group.text name="purchase_price" label="{{ trans('items.purchase_price') }}"
                            v-bind:disabled="purchase_information" />

                        <base-input label="{{ trans_choice('general.taxes', 1) }}" not-required
                            class="sm:col-span-3 el-select-tags-pl-38   form-element-sm d-inline-block col-md-12 h-100">

                            <el-select v-model="form.tax_ids" multiple @remove-tag="removeTaxElement"
                                placeholder="Select Value">
                                <el-option v-for="(item, index) in taxes" :key="index"
                                    :label="item" :value="index">
                                </el-option>
                            </el-select>
                        </base-input>

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">
                        <x-form.group.date name="production_date" id="production_date" date-format="Y-m-d"
                            label="{{ trans('items.production_date') }}" :value="$item->inventory()->value('production_date')" not-required />

                        <x-form.group.date name="expire_date" id="expire_date" date-format="Y-m-d"
                            label="{{ trans('items.expire_date') }}" :value="$item->inventory()->value('expire_date')" not-required />

                        <x-form.group.date name="receive_date" id="receive_date" date-format="Y-m-d"
                            label="{{ trans('items.receive_date') }}" :value="$item->inventory()->value('receive_date')" not-required />
                    </x-slot>
                </x-form.section>

                @can('read-inventory-modifiers')
                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('items.additional') }}"
                                description="{{ trans('inventory::general.description') }}" />
                        </x-slot>

                        <x-slot name="body">

                            {{-- <x-form.group.select multiple name="modifiers_group_ids"
                        label="{{ trans_choice('inventory::general.modifiers-group', 1) }}"
                        :options="$modifiers_groups"
                        :selected="$modifiers_groups_selected"
                        not-required form-group-class="sm:col-span-3 el-select-tags-pl-38" /> --}}

                            <base-input label="{{ trans_choice('inventory::general.modifiers-group', 1) }}" not-required
                                class="sm:col-span-3 el-select-tags-pl-38 form-element-sm d-inline-block col-md-12 h-100">

                                <el-select v-model="form.modifiers_group_ids" multiple
                                    @remove-tag="removeModifierGroupElement" placeholder="Select Value">
                                    <el-option v-for="(item, index) in modifiers_groups" :key="index"
                                        :label="item" :value="index">
                                    </el-option>
                                </el-select>
                            </base-input>

                        </x-slot>
                    </x-form.section>
                @endcan

                @if (in_array((string) setting('pos.exhibition.enable_exhibition_integration', 0), ['true', '1'], true))
                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('pos::settings.exhibition_integration.title') }}"
                                description="" />
                        </x-slot>

                        <x-slot name="body">

                            <x-form.group.text name="tariffCode"
                                label="{{ trans_choice('general.tariff_code', 1) }}" />


                            <x-form.group.text name="tariffCodeDescriptionArabic"
                                label="{{ trans_choice('general.tariff_code_description_arabic', 1) }}" />


                            <x-form.group.number name="customsDuty"
                                label="{{ trans_choice('general.customs_duty', 1) }}" />



                        </x-slot>
                    </x-form.section>
                @endif

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('inventory::general.name') }}"
                            description="{{ trans('inventory::general.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.checkbox name="returnable" id="item-returable" :options="['true' => trans('inventory::general.returnable')]"
                            @input="onCanReturnable($event)" form-group-class="sm:col-span-2"
                            checkbox-class="sm:col-span-6" :checked="$item->inventory()->value('returnable')" />

                        @if ($iventoryHasBatch->isEmpty())
                            <x-form.group.checkbox name="track_inventory" id="item-track-inventory" :options="['true' => trans('inventory::items.track_inventory')]"
                                @input="onCanTrack($event)" form-group-class="sm:col-span-2"
                                checkbox-class="sm:col-span-6" :checked="$item->inventory()->first()" />
                        @endif


                        <x-form.group.checkbox name="is_raw_material" id="item-track-inventory" :options="['true' => trans('inventory::items.is_raw_material')]"
                            @input="onIsRawMaterial($event)" form-group-class="sm:col-span-2"
                            checkbox-class="sm:col-span-6" />

                            <x-form.group.checkbox name="is_made_in_saudi" id="item-made-in-saudi" :options="['1' => trans('items.made_in_saudi')]"
                                @input="onMadeInSaudi($event)" form-group-class="sm:col-span-2"
                                checkbox-class="sm:col-span-6" :checked="$item->is_made_in_saudi" />
                    </x-slot>
                </x-form.section>

                @if ($iventoryHasBatch->isEmpty())
                    <x-form.section v-if="form.track_inventory.length || form.track_inventory == true">
                        <x-slot name="body">
                            <x-form.group.text name="sku" label="{{ trans('inventory::general.sku') }}"
                                :value="$sku" form-group-class="sm:col-span-3" />

                            <x-form.group.select name="unit" label="{{ trans('inventory::general.unit') }}"
                                :options="$units" :selected="$item->inventory()->value('unit') ??
                                    old('default_unit', setting('inventory.default_unit'))" form-group-class="sm:col-span-3" />

                            <x-form.group.text name="barcode" label="{{ trans('inventory::general.barcode') }}"
                                :value="$item->inventory()->value('barcode')" form-group-class="sm:col-span-3" not-required />

                            <div class="sm:col-span-6">
                                <x-table>
                                    <x-table.thead>
                                        <x-table.tr class="flex items-center px-1">
                                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                                {{ trans_choice('inventory::general.warehouses', 1) }}
                                                <label class="text-red-600">*</label>
                                            </x-table.th>
                                            <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                                {{ trans('inventory::items.total_stock') }}
                                            </x-table.th>
                                            <x-table.th class="w-1/12 hidden text-center sm:table-cell">
                                                <x-tooltip placement="top"
                                                    message="{{ trans('inventory::items.opening_stock') }}">
                                                    {{ trans('inventory::items.sort_opening_stock') }}
                                                    <label class="text-red-600">*</label>
                                                </x-tooltip>
                                            </x-table.th>

                                            <x-table.th class="w-1/12 hidden text-center sm:table-cell">
                                                <x-tooltip placement="top"
                                                    message="{{ trans('inventory::items.reorder_level') }}">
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
                                                <x-tooltip placement="top"
                                                    message="{{ trans('inventory::items.sort_reorder_quantity') }}">
                                                    {{ trans('inventory::items.sort_reorder_quantity') }}
                                                </x-tooltip>
                                            </x-table.th>

                                            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                                                <x-tooltip placement="top"
                                                    message="{{ trans('inventory::items.bin_location') }}">
                                                    {{ trans('inventory::items.sort_bin_location') }}
                                                </x-tooltip>
                                            </x-table.th>

                                        </x-table.tr>
                                    </x-table.thead>
                                    <x-table.tbody>

                                        {{-- <div v-text="form.items"></div> --}}
                                        <x-table.tr data-table-list
                                            class="relative flex items-center px-1 border-b hover:bg-gray-100 group"
                                            v-for="(row, index) in form.items" ::index="index">
                                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                                <div class="flex w-10/12 flex-row">
                                                    <akaunting-select class="form-element-sm d-inline-block w-full"
                                                        :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}'"
                                                        :name="'items.' + index + '.warehouse_id'"
                                                        :data-field="'warehouses'"
                                                        :options="{{ json_encode($warehouses) }}"
                                                        :value="row.warehouse_id"
                                                        @interface="row.warehouse_id = $event"
                                                        @change="onWarehouseChange($event, index)"
                                                        :no-data-text="'{{ trans('general.no_data') }}'"
                                                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"></akaunting-select>

                                                    <div class="w-2/12 px-1 py-3 text-xs">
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

                                            <x-table.td class="hidden w-1/12 sm:table-cell">
                                                <div class="flex flex-col relative sm:col-span-3 required"
                                                    :class="[{ 'has-error': form.errors.has('items.' + index +
                                                            '.opening_stock') }
                                                    ]">
                                                    <input
                                                        class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="opening_stock"
                                                        name="items.' + index + '.opening_stock'"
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

                                            <x-table.td class="hidden w-1/12 sm:table-cell">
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

                                            <x-table.td class="hidden w-1/12 sm:table-cell">
                                                <x-form.group.text name="items[][reorder_level]"
                                                    data-item="reorder_level" v-model="row.reorder_level" />
                                            </x-table.td>
                                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                                <div class="flex flex-row items-center">
                                                    <akaunting-select class="form-element-sm d-inline-block w-full"
                                                        :placeholder="'Reorder Type'"
                                                        :name="'items.' + index + '.reorder_type'"
                                                        :data-field="'reorder_type'" :value="row.reorder_type"
                                                        :options="{
                                                            'warehouse': 'warehouse',
                                                            'vendor': 'vendor'
                                                        }"
                                                        @interface="form.items[index].reorder_type = $event"
                                                        @change="onChangereorder_type($event, index)"
                                                        :no-data-text="'{{ trans('general.no_data') }}'"
                                                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                                    </akaunting-select>
                                                </div>
                                            </x-table.td>
                                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                                <div class="flex flex-row items-center">
                                                    <div class="flex flex-row items-center">
                                                        <akaunting-select
                                                            v-if="form.items[index].reorder_type === 'warehouse'"
                                                            class="form-element-sm d-inline-block w-full"
                                                            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)]) }}'"
                                                            :name="'items.' + index + '.reorder_warehouse_id'"
                                                            :data-field="'reorder_warehouse_id'"
                                                            :options="{{ json_encode($warehouses) }}"
                                                            :value="form.items[index].reorder_warehouse_id"
                                                            :value="row.reorder_warehouse_id"
                                                            @change="form.items[index].reorder_warehouse_id = $event"
                                                            :no-data-text="'{{ trans('general.no_data') }}'"
                                                            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                                        </akaunting-select>
                                                    </div>
                                                    <akaunting-select
                                                        v-if="form.items[index].reorder_type !== 'warehouse'"
                                                        :disabled="form.items[index].reorder_type !== 'vendor'"
                                                        class="form-element-sm d-inline-block w-full"
                                                        :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.vendors', 1)]) }}'"
                                                        :value="row.vendor_id" :name="'items.' + index + '.vendor_id'"
                                                        :data-field="'vendor_id'"
                                                        :options="{{ json_encode($vendors) }}"
                                                        :value="form.items[index].vendor_id"
                                                        @change="form.items[index].vendor_id = $event"
                                                        :no-data-text="'{{ trans('general.no_data') }}'"
                                                        :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                                                    </akaunting-select>


                                                </div>
                                            </x-table.td>

                                            <x-table.td class="w-1/12 hidden sm:table-cell">
                                                <div class="flex flex-col"
                                                    :class="[{
                                                        'has-error': form.errors.has('items.' + index +
                                                            '.reorder_quantity')
                                                    }]">

                                                    <x-form.group.text name="items[][reorder_quantity]"
                                                        data-item="reorder_quantity" v-model="row.reorder_quantity" />
                                                    <span
                                                        class="invalid-feedback block text-xs text-red whitespace-normal"
                                                        v-if="form.errors.has('items.' + index + '.reorder_quantity')"
                                                        v-html="form.errors.get('items.' + index + '.reorder_quantity')">
                                                    </span>
                                                </div>
                                            </x-table.td>

                                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                                <div class="flex items-center gap-1">
                                                    <div class="w-8/12">
                                                        <akaunting-select class="form-element-sm d-inline-block w-full"
                                                            :placeholder="'Select bin location'"
                                                            :name="'items.' + index + '.bin_location_id'"
                                                            :data-field="'binlocations'"
                                                            :disabled="!row.binlocations || row.binlocations.length === 0"
                                                            :options="row.binlocations ? row.binlocations : []"
                                                            :value="row.default_bin_location_id"
                                                            v-model="row.default_bin_location_id"
                                                            @interface="row.bin_location_id = $event"
                                                            :no-data-text="'No bin locations'"
                                                            :no-matching-data-text="'No matching bin locations'"></akaunting-select>

                                                        <input class="form-control" data-item="binlocations"
                                                            required="required" name="items[][binlocations]"
                                                            v-model="row.binlocations" type="hidden"
                                                            autocomplete="off">

                                                        <input type="hidden" class="form-element"
                                                            data-item="default_bin_location_id"
                                                            name="items[][default_bin_location_id]"
                                                            v-model="row.default_bin_location_id">
                                                    </div>
                                                    <x-button type="button" @click="onDeleteItem(index)"
                                                        class="px-3 w-4/12 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                                                        override="class">
                                                        <span
                                                            class="w-full text-lg text-gray-300 material-icons-outlined group-hover:text-gray-500">delete</span>
                                                    </x-button>
                                                </div>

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
                        </x-slot>
                    </x-form.section>
                @endif

                @can('update-inventory-items')
                    <x-form.section>
                        <x-slot name="foot">
                            <div class="flex gap-3 justify-end">
                                <x-form.buttons cancel-route="inventory.items.index" />
                                {{-- Go to bin locations --}}
                                {{-- @if ($warehouse_module_enabled && $item->type !== 'service')
                                    <a href="{{ route('warehouse.items-bin-locations.show', ['item' => $item->id]) }}"
                                        class="relative flex items-center justify-center bg-schemeSecondary-green hover:bg-schemeTertiary-green text-white px-6 py-1.5 text-base rounded-lg disabled:bg-green-100"
                                        target="_blank" rel="noopener noreferrer">
                                        {{ trans_choice('warehouse::binLocations.name', 2) }}</a>
                                @endif --}}
                            </div>
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var barcode_type = '{{ setting('inventory.barcode_type') }}'
            var inventory_items = {!! json_encode($inventory_items) !!};
            var text_can_not_negative = "{{ trans('inventory::items.can_not_be_negative') }}";
            var binlocations = {!! json_encode($binLocations) !!}
            var taxes = {!! json_encode($taxes) !!};
            var selected_tax = {!! json_encode($item->taxes) !!};
            var modifiers_groups = {!! json_encode($modifiers_groups) !!};
            var modifiers_groups_selected = {!! json_encode($modifiers_groups_selected) !!};
            @if ($companyIsVendor)
                let subcategories = {!! json_encode($subcategories) !!};
            @else
                let subcategories = [];
            @endif
        </script>
    @endpush

    <x-script file="inventory/items" />
</x-layouts.admin>
