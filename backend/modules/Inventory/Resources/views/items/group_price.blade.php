<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('general.name') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('inventory::general.sku') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                {{ trans('inventory::general.barcode') }}
            </x-table.th>

            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('items.sale_price') }}">
                    {{ trans('inventory::general.sort_sale_price') }}
                    <label class="text-red-600">*</label>
                </x-tooltip>
            </x-table.th>

            <x-table.th class="w-2/12 hidden text-center sm:table-cell">
                <x-tooltip placement="top" message="{{ trans('items.purchase_price') }}">
                    {{ trans('inventory::general.sort_purchase_price') }}
                    <label class="text-red-600">*</label>
                </x-tooltip>
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group" v-for="(group_row, group_index) in form.group_items">
            <x-table.td class="w-3/12 hidden sm:table-cell">
                <div class="flex flex-col" :class="[{'has-error': form.errors.has('group_items.' + group_index + '.name') }]">
                    <input  
                        class="form-element"
                        data-item="name"
                        name="group_items.' + group_index + '.name'"
                        v-model="group_row.name"
                        type="text"
                        autocomplete="off"
                        @change="form.errors.clear('group_items.' + group_index + '.name')" 
                    >
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('group_items.' + group_index + '.name')"
                        v-html="form.errors.get('items.' + group_index + '.name')">
                    </span>
                </div>

                <x-form.input.hidden data-item="variant_value_id" name="group_items[][variant_value_id]" v-model="group_row.variant_value_id" />
                <x-form.input.hidden name="enabled" value=1 />
            </x-table.td>

            <x-table.td class="w-3/12 hidden sm:table-cell">
                <div class="flex flex-col" :class="[{'has-error': form.errors.has('group_items.' + group_index + '.sku') }]">
                    <input  
                        class="form-element"
                        data-item="sku"
                        name="group_items.' + group_index + '.sku'"
                        v-model="group_row.sku"
                        type="text"
                        autocomplete="off"
                        @change="form.errors.clear('group_items.' + group_index + '.sku')" 
                    >
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('group_items.' + group_index + '.sku')"
                        v-html="form.errors.get('items.' + group_index + '.sku')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-col" :class="[{'has-error': form.errors.has('group_items.' + group_index + '.barcode') }]">
                    <input  
                        class="form-element"
                        data-item="barcode"
                        name="group_items.' + group_index + '.barcode'"
                        v-model="group_row.barcode"
                        type="text"
                        autocomplete="off"
                        @change="form.errors.clear('group_items.' + group_index + '.barcode')" 
                    >
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('group_items.' + group_index + '.barcode')"
                        v-html="form.errors.get('items.' + group_index + '.barcode')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-col" :class="[{'has-error': form.errors.has('group_items.' + group_index + '.sale_price') }]">
                    <input  
                        class="form-element"
                        data-item="sale_price"
                        name="group_items.' + group_index + '.sale_price'"
                        v-model="group_row.sale_price"
                        type="text"
                        autocomplete="off"
                        @change="form.errors.clear('group_items.' + group_index + '.sale_price')" 
                    >
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('group_items.' + group_index + '.sale_price')"
                        v-html="form.errors.get('items.' + group_index + '.sale_price')">
                    </span>
                </div>
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell">
                <div class="flex flex-col" :class="[{'has-error': form.errors.has('group_items.' + group_index + '.purchase_price') }]">
                    <input  
                        class="form-element"
                        data-item="purchase_price"
                        name="group_items.' + group_index + '.purchase_price'"
                        v-model="group_row.purchase_price"
                        type="text"
                        autocomplete="off"
                        @change="form.errors.clear('group_items.' + group_index + '.purchase_price')" 
                    >
                    <span class="invalid-feedback block text-xs text-red whitespace-normal"
                        v-if="form.errors.has('group_items.' + group_index + '.purchase_price')"
                        v-html="form.errors.get('items.' + group_index + '.purchase_price')">
                    </span>
                </div>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>