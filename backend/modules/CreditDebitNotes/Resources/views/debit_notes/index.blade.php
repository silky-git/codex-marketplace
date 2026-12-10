<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('credit-debit-notes::general.debit_notes', 2) }}
    </x-slot>

    <x-slot name="favorite"
            :title="trans_choice('credit-debit-notes::general.debit_notes', 2)"
            icon="description"
            route="credit-debit-notes.debit-notes.index"
    ></x-slot>

    <x-slot name="buttons">
        <x-documents.index.buttons
            type="debit-note"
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
                <x-dropdown.link href="{{ route('import.create', ['credit-debit-notes', 'debit-notes']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('credit-debit-notes.debit-notes.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    {{--TODO: fix getting page in the App\Traits\ViewComponents
    replace dashes with undescore
    --}}
    <x-slot name="content">
        <x-documents.index.content
            type="debit-note"
            page="debit_notes"
            :documents="$debit_notes"
            active-tab="debit-note"
            hide-due-at
            url-docs-path="https://acc.silkysystems.com/docs/app-manual/accounting/credit-debit-notes"
            bulk-action-class="Modules\CreditDebitNotes\BulkActions\DebitNotes"
        />
    </x-slot>

    <x-script folder="debit_notes" file="documents" />

</x-layouts.admin>
