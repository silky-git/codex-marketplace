<x-form id="edit_benefit_form" method="PATCH" :route="['payroll.modals.payroll.employee.benefit.modal.update', ['company_id' => company_id(), 'benefit' => $benefit->id]]" :model="$benefit">
    <x-form.section>
        <x-slot name="body">
            <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}" :options="$type" :selected="$benefit->type" form-group-class="sm:col-span-3" />

            <x-form.group.money name="amount" label="{{ trans('general.amount') }}" :value="$benefit->amount" autofocus="autofocus" :currency="$currency" />

            <x-form.group.select name="recurring" label="{{ trans('payroll::general.recurring') }}" :options="$recurring" :selected="$benefit->recurring" form-group-class="sm:col-span-3" />

            <x-form.group.number name="from_date" label="{{ trans('payroll::general.from_date') }}" :value="$benefit->from_date" not-required />

            <x-form.group.number name="to_date" label="{{ trans('payroll::general.to_date') }}" :value="$benefit->to_date" not-required />

            <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required />        
        </x-slot>
    </x-form.section>
</x-form>

