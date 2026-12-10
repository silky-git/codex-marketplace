<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('expenses::general.expense_claims', 1) . ': ' . $expense_claim->document_number }}
    </x-slot>

    <x-slot name="buttons">
        <x-documents.show.buttons
            type="expense-claim"
            :document="$expense_claim"
        />
    </x-slot>

    <x-slot name="content">
        <x-documents.show.content
            type="expense-claim"
            :document="$expense_claim"
            hide-button-received
            hide-button-email
            hide-send
            hide-receive
            hide-get-paid
            hide-schedule
            hide-children
            :hide-make-payment="!user()->can('update-expenses-paid-expense-claims')"
        />
    </x-slot>

    @push('body_end')
        <div id="expenses-vue-entrypoint">
            <component v-bind:is="component"></component>
        </div>
    @endpush

    @push('scripts_start')
        <link rel="stylesheet" href="{{ asset('public/css/print.css?v=' . version('short')) }}" type="text/css">
    @endpush

    <x-documents.script
        alias="expenses"
        file="expense_claims/show"
    />
</x-layouts.admin>