<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('warehouse::racks.name', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="rackForm" route="warehouse.racks.store">
                @include('warehouse::racks.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="warehouse" file="rack" />
</x-layouts.admin>
