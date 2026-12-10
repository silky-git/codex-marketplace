<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.new', ['type' => trans_choice('credit-debit-notes::general.debit_notes', 1)]) }}
    </x-slot>

    <x-slot name="favorite"
            title="{{ trans('general.title.new', ['type' => trans_choice('credit-debit-notes::general.debit_notes', 1)]) }}"
            icon="description"
            route="credit-debit-notes.credit-notes.create"
    ></x-slot>

    <x-slot name="content">
        <x-documents.form.content
            type="sales-debit-note"
            hide-company
            hide-footer
            hide-edit-item-columns
            hide-due-at
            hide-order-number
            hide-recurring
            hide-attachment
            text-item-description="general.description"
        />
    </x-slot>

    <x-documents.script
        :items="$invoice_items"
        folder="credit-notes"
        file="documents"
    />
</x-layouts.admin>
