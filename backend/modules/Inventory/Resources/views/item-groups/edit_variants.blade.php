<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('general.name') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-9/12 hidden text-center sm:table-cell">
                {{ trans_choice('inventory::variants.values', 2) }}
                <label class="text-red-600">*</label>
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr v-for="(variant_row, variant_index) in form.variants">
            <x-table.td class="w-3/12 hidden sm:table-cell">
                <akaunting-select class="form-element-sm d-inline-block col-md-12"
                    :name="'items.' + variant_index + '.variant_id'" :data-field="'variants'"
                    :options="{{ json_encode($variants) }}" :value="variant_row.variant_id"
                    @interface="variant_row.variant_id = $event" @change="getVariantsValue($event, variant_index)"
                    {{-- :form-error="form.errors.get('items.' + variant_index + '.variant_id')" --}} :no-data-text="'{{ trans('general.no_data') }}'"
                    :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"></akaunting-select>
            </x-table.td>

            <x-table.td class="w-8/12 hidden sm:table-cell">
                <el-select :disabled="!selected_variants[variant_index].variant_values.length"
                    v-model="form.variants[variant_index].variant_values"
                    @change="onAddVariantValue($event, variant_index)" multiple @remove-tag="onDeleteVariantValue"
                    placeholder="Select Value">
                    <el-option v-for="variant in selected_variants[variant_index].variant_values"
                        :disabled="form.variants[variant_index].variant_values.includes(variant.value)"
                        :key="variant.value" :label="variant.label" :value="variant.value">
                    </el-option>
                </el-select>
                <input name="fake" data-field="variants" type="hidden" v-model="variant_row.fake">
            </x-table.td>

            <x-table.td class="w-1/12 hidden sm:table-cell none-truncate">
                <x-button type="button" @click="onDeleteVariant(variant_index)"
                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                    override="class">
                    <span
                        class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
                </x-button>
            </x-table.td>
        </x-table.tr>

        <x-table.tr id="addItem" v-show="! add_variant_disabled">
            <x-table.td class="w-full hidden sm:table-cell">
                <x-button type="button" override="class" @click="onAddVariant"
                    class="w-full text-secondary flex items-center justify-center" title="{{ trans('general.add') }}">
                    <span class="material-icons-outlined text-base font-bold mr-1">add</span>
                    {{ trans('general.form.add', ['field' => trans_choice('inventory::general.variants', 1)]) }}
                </x-button>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
