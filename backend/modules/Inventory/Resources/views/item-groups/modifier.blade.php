<x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
    <x-table.td class="w-96 hidden sm:table-cell">
        <akaunting-select
            class="form-element-sm d-inline-block col-md-12"
            :name="'items.modifier_id'"
            :data-field="'modifiers'"
            :options="{{ json_encode($modifiers) }}"
            :value="'{{ old('modifier_id') }}'"
            multiple
            @interface="form.modifiers = $event"
            :form-error="form.errors.get('items.modifier_id')"
            :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
        ></akaunting-select>
    </x-table.td>
</x-table.tr>
