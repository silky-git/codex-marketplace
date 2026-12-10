<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('general.category') }}
                <label class="text-red-600">*</label>
            </x-table.th>

            <x-table.th class="w-9/12 hidden text-center sm:table-cell">
                {{ trans_choice('inventory::sideItems.items', 2) }}
                <label class="text-red-600">*</label>
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr v-for="(sideItem_row, sideItem_index) in form.sideItems">
            <x-table.td class="w-3/12 hidden sm:table-cell">
                <akaunting-select class="form-element-sm d-inline-block col-md-12"
                    :name="'items.' + sideItem_index + '.sideItem_id'" :data-field="'sideItems'"
                    :options="{{ json_encode($sideItems) }}" :value="sideItem_row.sideItem_id"
                    @interface="sideItem_row.sideItem_id = $event" @change="getSideItemsValue($event, sideItem_index)"
                    :no-data-text="'{{ trans('general.no_data') }}'"
                    :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"></akaunting-select>
            </x-table.td>

            <x-table.td class="w-8/12 hidden sm:table-cell">
                <el-select :disabled="!selected_sideItems[sideItem_index].sideItem_values.length"
                    v-model="form.sideItems[sideItem_index].sideItem_values" multiple
                    placeholder="Select Value">
                    <el-option v-for="sideItem in selected_sideItems[sideItem_index].sideItem_values"
                        :disabled="form.sideItems[sideItem_index].sideItem_values.includes(sideItem.value)"
                        :key="sideItem.value" :label="sideItem.label" :value="sideItem.value">
                    </el-option>
                </el-select>
                <input name="fake" data-field="sideItems" type="hidden" v-model="sideItem_row.fake">
            </x-table.td>

            <x-table.td class="w-1/12 hidden sm:table-cell none-truncate">
                <x-button type="button" @click="onDeleteSideItem(sideItem_index)"
                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                    override="class">
                    <span
                        class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
                </x-button>
            </x-table.td>
        </x-table.tr>

        <x-table.tr id="addItem" v-show="! add_sideItem_disabled">
            <x-table.td class="w-full hidden sm:table-cell">
                <x-button type="button" override="class" @click="onAddSideItem"
                    class="w-full text-secondary flex items-center justify-center" title="{{ trans('general.add') }}">
                    <span class="material-icons-outlined text-base font-bold mr-1">add</span>
                    {{ trans('general.form.add', ['field' => trans_choice('inventory::general.sideItems', 1)]) }}
                </x-button>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
