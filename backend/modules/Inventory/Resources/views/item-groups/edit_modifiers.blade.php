<x-table>
    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="w-3/12 hidden sm:table-cell">
                {{ trans('general.group') }}
                <label class="text-red-600">*</label>
            </x-table.th>
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        <x-table.tr>
            <x-table.td class="w-8/12 hidden sm:table-cell">
                <akaunting-select
                    class="form-element-sm d-inline-block col-md-12"
                    :name="'items.modifier_id'"
                    :data-field="'modifiers'"
                    :options="{{ json_encode($modifiers) }}"
                    :value="selected_modifiers.map(modifier => modifier.modifier_id)"
                    multiple
                    @interface="form.modifiers = $event"
                    :form-error="form.errors.get('items.modifier_id')"
                    :no-data-text="'{{ trans('general.no_data') }}'"
                    :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
            ></akaunting-select>
            </x-table.td>
        </x-table.tr>
    </x-table.tbody>
</x-table>
