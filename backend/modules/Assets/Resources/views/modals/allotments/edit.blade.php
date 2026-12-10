<x-form id="edit_allotment_form" method="PATCH" :route="['assets.modals.allotments.update', $allotment->id]" :model="$allotment">
    <div class="grid sm:grid-cols-6 gap-x-8 gap-y-6 my-3.5">
        <x-form.group.select remote name="employee_contact_id" label="{{ trans_choice('employees::general.employees', 1) }}" value="{{ $allotment->employee->contact_id }}" :options="$contacts" remote_action="{{ route('vendors.index') . '?search=type:employee' }}" />

        <x-form.group.date name="given_date" id="given_date" date-format="Y-m-d" :value="$allotment->given_date" label="{{ trans('assets::allotments.given_date') }}"/>

        <x-form.group.date name="return_date" id="return_date" date-format="Y-m-d" label="{{ trans('assets::allotments.return_date') }}" :value="$allotment->return_date" not-required/>

        <x-form.input.hidden name="asset_id" id="asset_id" :value="$allotment->asset_id" />
    </div>
</x-form>
