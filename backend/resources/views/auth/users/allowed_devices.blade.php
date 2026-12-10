<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-5/12 ml-3 hidden sm:table-cell">
                {{ trans('general.device_type') }}
            </x-table.th>
            <x-table.th class="w-7/12 ml-3 hidden sm:table-cell">
                {{ trans('general.device_id') }}
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group"
            v-for="(row, index) in devices" ::index="index">
            <x-table.td class="w-5/12 hidden ml-7 sm:table-cell">
                <akaunting-select class="form-element-sm d-inline-block w-9/12" placeholder=""
                    :name="'devices.' + index + '.device_type'" :data-field="'device_type'"
                    :options="{{ json_encode($device_types) }}" v-model="row.device_type" value="web" @interface="row.device_type = $event"
                    :no-data-text="'{{ trans('general.no_data') }}'"
                    :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"></akaunting-select> </x-table.td>

            <x-table.td class="w-7/12 hidden sm:table-cell">
                <x-form.group.text name="devices[][device_id]" value="" data-item="device_id"
                    v-model="row.device_id" />
            </x-table.td>

            <x-table.td class="w-2/12 hidden sm:table-cell none-truncate" override="class">
                <x-button type="button" @click="onDeleteDevice(index)"
                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                    override="class">
                    <span
                        class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
                </x-button>
            </x-table.td>
        </x-table.tr>
        <x-table.tr id="addItem">
            <x-table.td class="w-full hidden sm:table-cell">
                <x-button type="button" @click="onAddDevice" override="class"
                    class="w-full text-secondary flex items-center justify-center" title="{{ trans('general.add') }}">
                    <span class="material-icons-outlined text-base font-bold mr-1">add</span>
                    {{ trans('general.form.add', ['field' => trans('general.device')]) }}
                </x-button>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
