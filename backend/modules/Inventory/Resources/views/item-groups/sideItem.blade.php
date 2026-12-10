<x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group" v-for="(sideItem_row, sideItem_index) in form.sideItems">
    <x-table.td class="w-3/12 hidden sm:table-cell">
        <akaunting-select
            class="form-element-sm d-inline-block col-md-12"
            :name="'items.' + sideItem_index + '.sideItem_id'"
            :data-field="'sideItems'"
            :options="{{ json_encode($sideItems) }}"
            :value="'{{ old('sideItem_id') }}'"
            @interface="sideItem_row.sideItem_id = $event"
            @change="getSideItemsValue($event, sideItem_index)"
            :form-error="form.errors.get('items.' + sideItem_index + '.sideItem_id')"
            :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
        ></akaunting-select>
    </x-table.td>

    <x-table.td class="w-8/12 hidden sm:table-cell">
        <el-select
            class="form-element-sm d-inline-block col-md-12 h-100"
            :disabled="!selected_sideItems[sideItem_index].sideItem_values.length"
            v-model="form.sideItems[sideItem_index].sideItem_values"
            multiple
            filterable
            select-all
            placeholder="Select Value"
        >
            <el-option
            v-for="sideItem in selected_sideItems[sideItem_index].sideItem_values"
            :key="sideItem.value"
                :label="sideItem.label"
                :value="sideItem.value">
            </el-option>
        </el-select>
        <input name="fake" data-field="sideItems" type="hidden" v-model="sideItem_row.fake">
    </x-table.td>

    <x-table.td class="w-1/12 hidden sm:table-cell none-truncate" override="class">
        <x-button type="button" @click="onDeleteSideItem(sideItem_index)" class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50" override="class">
            <span class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
        </x-button>
    </x-table.td>
</x-table.tr>
