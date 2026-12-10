<x-layouts.print>
    <x-slot name="title">
        {{ trans_choice('expenses::general.expense_claims', 1) . ': ' . $expense_claim->document_number }}
    </x-slot>

    <x-slot name="content">
        <x-documents.template.ddefault
            type="expense-claim"
            :document="$expense_claim"
        />
    </x-slot>
</x-layouts.print>
