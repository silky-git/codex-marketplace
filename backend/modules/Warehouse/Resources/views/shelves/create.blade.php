<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('warehouse::shelves.name', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="shelveForm" route="warehouse.shelves.store">
                @include('warehouse::shelves.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="warehouse" file="shelve" />
</x-layouts.admin>
