<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('expenses::general.expense_claims', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('expenses::general.expense_claims', 2) }}"
        icon="description"
        route="expenses.expense-claims.index"
    ></x-slot>

    <x-slot name="buttons">
        <x-documents.index.buttons
            type="expense-claim"
            hide-import
            hide-export
            check-permission-create
        />
    </x-slot>

    <x-slot name="content">
        @if($expense_claims->count())
        <x-expenses::expense-claims-kanban-board />
        
        <x-expenses::expense-claims-widgets />
        @endif

        <x-documents.index.content
            type="expense-claim"
            :documents="$expense_claims"
            bulk-action-class="Modules\Expenses\BulkActions\ExpenseClaims"
            search-string-model="Modules\Expenses\Models\ExpenseClaim"
            url-docs-path="https://acc.silkysystems.com/docs/app-manual/hr/expenses"
            class-issued-at="col-lg-1 col-xl-1 d-none d-lg-block text-left"
            :text-document-number="trans('expenses::expense_claims.claim_number')"
            :text-issued-at="trans('expenses::expense_claims.expense_date')"
            hide-summary
            without-tabs
        />
    </x-slot>

    <x-documents.script
        alias="expenses"
        file="expense_claims/index"
    />
</x-layouts.admin>
