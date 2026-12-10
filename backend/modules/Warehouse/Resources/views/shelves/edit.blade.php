<x-layouts.admin>
    <x-slot
        name="title">{{ trans('general.title.edit', ['type' => trans_choice('warehouse::shelves.name', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="shelveForm" method="PATCH" :route="['warehouse.shelves.update', $shelve->id]" :model="$shelve">
                @include('warehouse::shelves.fields')
            </x-form>
        </x-form.container>
    </x-slot>


    @push('scripts_start')
        <script type="text/javascript">
            var shelve = {!! json_encode($shelve) !!};
        </script>
    @endpush

    <x-script folder="warehouse" file="shelve" />
</x-layouts.admin>
