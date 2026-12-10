<x-form id="form-transaction" :route="['expenses.modals.documents.document.refusals.store', $document->id]">
    <x-form.section>
        <x-slot name="body">
            <base-alert type="warning" v-if="typeof form.response !== 'undefined' && form.response.error" v-html="form.response.message"></base-alert>

            <x-form.group.textarea
                name="reason"
                :label="trans('expenses::expense_claims.reason')"
            />
        </x-slot>
    </x-form.section>
</x-form>
