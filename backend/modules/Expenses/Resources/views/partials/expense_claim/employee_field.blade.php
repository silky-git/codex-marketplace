<x-form.group.select
    name="employee_contact_id"
    :label="trans_choice('employees::general.employees', 1)"
    form-group-class="sm:col-span-2"
    :options="$contacts"
    :selected="$employee_contact_id"
    remote
    :remote-action="route('vendors.index') . '?search=type:employee'"
/>