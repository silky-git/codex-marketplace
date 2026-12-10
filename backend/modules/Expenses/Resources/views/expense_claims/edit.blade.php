<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('expenses::general.expense_claims', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-documents.form.content
            type="expense-claim"
            :document="$expense_claim"
            hide-company
            hide-footer
            hide-edit-item-columns
            hide-order-number
            hide-recurring
            hide-send-to
            is-purchase-price
        />
    </x-slot>

    <x-documents.script
        alias="expenses"
        :items="$expense_claim->items"
        file="expense_claims/edit"
    />
</x-layouts.admin>
