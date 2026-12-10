<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('credit-debit-notes::general.debit_notes', 2) }}
    </x-slot>

    <x-slot name="favorite"
            :title="trans_choice('credit-debit-notes::general.debit_notes', 2)"
            icon="description"
            route="credit-debit-notes.credit-notes.index"
    ></x-slot>
    <x-slot name="buttons">
        <x-documents.index.buttons
            type="sales-debit-note"
            check-create-permission
            permission-create="create-credit-debit-notes-credit-notes"
        />
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-credit-debit-notes-credit-notes')
                <x-dropdown.link href="{{ route('import.create', ['credit-debit-notes', 'credit-notes']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('credit-debit-notes.credit-notes.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

{{--TODO: fix getting page in the App\Traits\ViewComponents
replace dashes with undescore
--}}
    <x-slot name="content">
        <x-documents.index.content
            type="sales-debit-note"
            page="credit_notes"
            :documents="$sales_debit_notes"
            active-tab="credit-note"
            hide-due-at
            url-docs-path="https://acc.silkysystems.com/docs/app-manual/accounting/credit-debit-notes"
            bulk-action-class="Modules\CreditDebitNotes\BulkActions\CreditNotes"
        />
    </x-slot>

    <x-documents.script type="credit-note" />
</x-layouts.admin>
