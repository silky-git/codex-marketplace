<x-form.group.select
    name="approver_user_id"
    :label="trans('expenses::expense_claims.approver')"
    form-group-class="sm:col-span-2"
    :options="$approvers"
    :selected="$approver_user_id"
    remote
    :remote-action="route('expenses.approvers.index') . '?search=enabled:1'"
    not-required
/>