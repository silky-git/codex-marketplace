<x-form.section>
    <x-slot name="head">
        <x-form.section.head title="{{ trans('general.general') }}" />
    </x-slot>

    <x-slot name="body">

        <akaunting-select class="required sm:col-span-3"
            :form-classes="[{ 'has-error': form.errors.get('warehouse_id') }]"
            :title="'{{ trans_choice('warehouse::racks.fields.warehouse_id', 1) }}'"
            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::racks.fields.warehouse_id', 1)]) }}'"
            :name="'warehouse_id'" :options="{{ $warehouses }}" @interface="form.warehouse_id = $event"
            @change="onWarehouseChange()" :form-error="form.errors.get('warehouse_id')"
            :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'" v-model="warehouse_id">
        </akaunting-select>

        <akaunting-select class="required sm:col-span-3" :form-classes="[{ 'has-error': form.errors.get('zone_id') }]"
            :title="'{{ trans_choice('warehouse::racks.fields.zone_id', 1) }}'"
            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::racks.fields.zone_id', 1)]) }}'"
            :name="'zone_id'" :options="zones" @interface="form.zone_id = $event" @change="onZoneChange()"
            :form-error="form.errors.get('zone_id')" :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'" v-model="zone_id"
            :data-field="'zones'">
        </akaunting-select>

        <akaunting-select class="required sm:col-span-3" :form-classes="[{ 'has-error': form.errors.get('rack_id') }]"
            :title="'{{ trans_choice('warehouse::shelves.fields.rack_id', 1) }}'"
            :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('warehouse::shelves.fields.rack_id', 1)]) }}'"
            :name="'rack_id'" :options="racks" @interface="form.rack_id = $event"
            :form-error="form.errors.get('rack_id')" :no-data-text="'{{ trans('general.no_data') }}'"
            :no-matching-data-text="'{{ trans('general.no_matching_data') }}'" v-model="rack_id"
            :data-field="'racks'">
        </akaunting-select>

        <x-form.group.color name="color" label="{{ trans('warehouse::shelves.fields.color') }}" />


        <x-form.group.text name="bay" label="{{ trans('warehouse::shelves.fields.bay') }}" required />

        <x-form.group.text name="level" label="{{ trans('warehouse::shelves.fields.level') }}" required />

        <x-form.group.text name="position" label="{{ trans('warehouse::shelves.fields.position') }}" required />

        <x-form.group.select name="status" label="{{ trans_choice('warehouse::shelves.fields.status', 1) }}"
            :options="Modules\Warehouse\Helpers\Shelve::STATUS" :selected="$shelve->status ?? null" required />

    </x-slot>

</x-form.section>

<x-form.section class="mb-8">
    <x-slot name="head">
        <x-form.section.head title="{{ trans('warehouse::shelves.fields.additional') }}"
            description="{{ trans('warehouse::shelves.fields.in_cm') }}" />
    </x-slot>
    <x-slot name="body">

        <x-form.group.number form-group-class="sm:col-span-2" name="width"
            label="{{ trans('warehouse::shelves.fields.width') }}" not-required />

        <x-form.group.number form-group-class="sm:col-span-2" name="lenght"
            label="{{ trans('warehouse::shelves.fields.lenght') }}" not-required />

        <x-form.group.number form-group-class="sm:col-span-2" name="height"
            label="{{ trans('warehouse::shelves.fields.height') }}" not-required />

    </x-slot>
    <x-slot name="foot">
        <x-form.buttons cancel-route="warehouse.shelves.index" />
    </x-slot>
</x-form.section>
