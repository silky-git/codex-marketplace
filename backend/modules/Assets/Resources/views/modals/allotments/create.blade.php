<x-form id="create_allotment_form" route="assets.modals.allotments.store">
    <div class="grid sm:grid-cols-6 gap-x-8 gap-y-6 my-3.5">
        <x-form.group.select remote name="employee_contact_id" label="{{ trans_choice('employees::general.employees', 1) }}" :disabled="$employee_contact_id ? 'true' : 'false'" :options="$contacts" :value="$employee_contact_id," remote_action="{{ route('vendors.index') . '?search=type:employee' }}" />

        <x-form.group.date
            name="given_date"
            id="given_date"
            date-format="Y-m-d"
            label="{{ trans('assets::allotments.given_date') }}"
            change="setMinDate"
        />

        <x-form.group.date 
            name="return_date"
            id="return_date"
            date-format="Y-m-d"
            label="{{ trans('assets::allotments.return_date') }}"
            min-date="form.given_date"
            min-date-dynamic="min_date"
            data-value-min
            not-required
        />

        <x-form.input.hidden name="asset_id" id="asset_id" :value="$asset->id" />

        <x-form.input.hidden name="employee_id" id="employee_id" :value="$employee->id ?? null" />
    </div>
</x-form>
