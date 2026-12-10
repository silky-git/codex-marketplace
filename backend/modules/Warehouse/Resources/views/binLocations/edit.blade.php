<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('warehouse::binLocations.name', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="binLocation" method="PATCH" :route="['warehouse.bin-locations.update', $binLocation->id]" :model="$binLocation">
                @include('warehouse::binLocations.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
    <script type="text/javascript">
        var binLocation = {!! json_encode($binLocation) !!};
        </script>
    @endpush

    <x-script folder="warehouse" file="binLocation" />
</x-layouts.admin>
