<x-form id="new_deduction_form" method="PATCH" :route="['payroll.modals.payroll.employee.deduction.modal.update', ['company_id' => company_id(), 'deduction' => $deduction->id]]" :model="$deduction">
    <x-form.section>
        <x-slot name="body">
            <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}" :options="$type" :selected="$deduction->type" form-group-class="sm:col-span-3" />

            <x-form.group.money name="amount" label="{{ trans('general.amount') }}" :value="$deduction->amount" autofocus="autofocus" :currency="$currency" />

            <x-form.group.select name="recurring" label="{{ trans('payroll::general.recurring') }}" :options="$recurring" :selected="$deduction->recurring" form-group-class="sm:col-span-3" />

            <x-form.group.number name="from_date" label="{{ trans('payroll::general.from_date') }}" :value="$deduction->from_date" not-required />

            <x-form.group.number name="to_date" label="{{ trans('payroll::general.to_date') }}" :value="$deduction->to_date" not-required />

            <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required />        
        </x-slot>
    </x-form.section>
</x-form>

