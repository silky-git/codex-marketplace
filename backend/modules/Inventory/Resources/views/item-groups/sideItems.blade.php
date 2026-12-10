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
        @include('inventory::item-groups.sideItem')

        <x-table.tr id="addItem" v-show="! add_sideItem_disabled">
            <x-table.td class="w-full hidden sm:table-cell">
                <x-button type="button" override="class" @click="onAddSideItem"
                    class="w-full text-secondary flex items-center justify-center"
                    title="{{ trans('general.add') }}">
                    <span
                        class="material-icons-outlined text-base font-bold mr-1">add</span>
                    {{ trans('general.form.add', ['field' => trans_choice('inventory::general.sideItems', 1)]) }}
                </x-button>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
