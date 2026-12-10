<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('warehouse::binLocations.name', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="binLocation" route="warehouse.bin-locations.store">
                @include('warehouse::binLocations.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="warehouse" file="binLocation" />
</x-layouts.admin>
