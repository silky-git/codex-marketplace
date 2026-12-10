<x-form.section>
    <x-slot name="head">
        <x-form.section.head title="{{ trans('general.general') }}" />
    </x-slot>

    <x-slot name="body">
        <x-warehouse::warehouse />

        <div v-if="shelves_loaded" class="sm:col-span-3">
            <akaunting-select
            :form-classes="[{'has-error': form.errors.get('shelve_id') }]"
            :title="'{{ trans_choice('warehouse::binLocations.fields.shelve_id', 1) }}'"
            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::binLocations.fields.shelve_id', 1)])  }}'"
            name="shelve_id"
            :dynamic-options="shelves"
            @interface="form.shelve_id = $event"
            :form-error="form.errors.get('shelve_id')"
            :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'"
            :value="'{{ $binLocation->shelve_id ?? '' }}'"
        ></akaunting-select>
        </div>


        <x-form.group.text
            name="code"
            label="{{ trans('warehouse::binLocations.fields.code') }}"
            not-required
        />

        <x-form.group.number
            name="width"
            label="{{ trans('warehouse::binLocations.fields.width') }}"
            not-required
        />

        <x-form.group.number
            name="length"
            label="{{ trans('warehouse::binLocations.fields.length') }}"
            not-required
        />

        <x-form.group.number
            name="height"
            label="{{ trans('warehouse::binLocations.fields.height') }}"
            not-required
        />

        <x-form.group.toggle
            name="is_active"
            label="{{ trans('warehouse::binLocations.fields.is_active') . '?' }} "
            :value="$binLocation->is_active ?? 1"
        />
    </x-slot>
</x-form.section>

<x-form.section class="mb-8">
    <x-slot name="foot">
        <x-form.buttons cancel-route="warehouse.shelves.index" />
    </x-slot>
</x-form.section>
