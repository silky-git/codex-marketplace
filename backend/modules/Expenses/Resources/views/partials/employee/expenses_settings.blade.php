<x-form.section>
    <x-slot name="head">
        <x-form.section.head title="{{ trans('expenses::general.name') }}" />
    </x-slot>

    <x-slot name="body">
        <x-form.group.select
            name="approver_user_id"
            :label="trans_choice('expenses::general.expense_claims', 2) . ' ' . trans('expenses::expense_claims.approver')"
            :options="$approvers"
            :selected="$approver_user_id"
            remote
            :remote-action="route('expenses.approvers.index') . '?search=enabled:1'"
        />
    </x-slot>
</x-form.section>