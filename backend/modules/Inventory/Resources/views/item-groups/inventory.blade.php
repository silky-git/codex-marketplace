<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('general.name') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans_choice('inventory::general.warehouses', 1) }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                {{ trans('inventory::general.stock') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-3/12 hidden text-center sm:table-cell">
                {{ trans('inventory::items.reorder_level') }}
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group" v-for="(row, index) in form.items" ::index="index">
            <x-table.td class="w-3/12 hidden sm:table-cell">
                <x-form.group.text 
                    ::name="'items.' + index + '.name'" 
                    value="" 
                    data-item="name" 
                    v-model="row.name" 
                    @change="form.errors.clear('items.' + index + '.name')" 
                    v-error="form.errors.has('items.' + index + '.name')"
                    v-error-message="form.errors.get('items.' + index + '.name')"
                />

                <x-form.input.hidden data-item="variant_value_id" name="items[][variant_value_id]" v-model="row.variant_value_id" />
            </x-table.td>

            <x-table.td class="w-3/12 hidden sm:table-cell">
                <akaunting-select
                    class="form-element-sm d-inline-block col-md-12"
                    :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('inventory::general.warehouses', 1)])  }}'"
                    :name="'items.' + index + '.warehouse_id'"
                    :options="{{ json_encode($warehouses) }}"
                    :value="row.warehouse_id"
                    @interface="row.warehouse_id = $event"
                >
                </akaunting-select>
            </x-table.td>

            <x-table.td class="w-3/12 hidden sm:table-cell">
                <x-form.group.text 
                    ::name="'items.' + index + '.opening_stock'" 
                    value="" 
                    data-item="opening_stock" 
                    v-model="row.opening_stock" 
                    @change="form.errors.clear('items.' + index + '.opening_stock')" 
                    v-error="form.errors.has('items.' + index + '.opening_stock')"
                    v-error-message="form.errors.get('items.' + index + '.opening_stock')"
                />
            </x-table.td>

            <x-table.td class="w-3/12 hidden sm:table-cell">
                <x-form.group.text 
                    ::name="'items.' + index + '.reorder_level'" 
                    value="" 
                    data-item="reorder_level" 
                    v-model="row.reorder_level" 
                    @change="form.errors.clear('items.' + index + '.reorder_level')" 
                    v-error="form.errors.has('items.' + index + '.reorder_level')"
                    v-error-message="form.errors.get('items.' + index + '.reorder_level')"
                />
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
