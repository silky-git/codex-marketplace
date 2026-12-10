<x-form id="new_deduction_form" :route="['payroll.modals.employees.deduction.store', $employee->id]">
    <x-form.section>
        <x-slot name="body">
            <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}" :options="$type" form-group-class="sm:col-span-3" />

            <x-form.group.money name="amount" label="{{ trans('general.amount') }}" value="0" autofocus="autofocus" :currency="$currency" />

            <x-form.group.select name="recurring" label="{{ trans('payroll::general.recurring') }}" :options="$recurring" form-group-class="sm:col-span-3" />

            <x-form.group.number name="from_date" label="{{ trans('payroll::general.from_date') }}" not-required />

            <x-form.group.number name="to_date" label="{{ trans('payroll::general.to_date') }}" not-required />

            <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required />
        
            <x-form.input.hidden name="employee_id" value="{{ $employee->id }}" />
        </x-slot>
    </x-form.section>
</x-form>

