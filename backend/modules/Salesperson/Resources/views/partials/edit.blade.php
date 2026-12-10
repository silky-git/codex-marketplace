<x-form.group.select name="employee_id" label="{{ trans('salesperson::general.name') }}" :options="$salespersons" :selected="$employee" form-group-class="sm:col-span-2" not-required />
