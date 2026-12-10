<x-layouts.admin>
    <x-slot
        name="title">{{ trans('general.title.edit', ['type' => trans_choice('warehouse::racks.name', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="rackForm" method="PATCH" :route="['warehouse.racks.update', $rack->id]" :model="$rack">
                @include('warehouse::racks.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var rack = {!! json_encode($rack) !!};
        </script>
    @endpush

    <x-script folder="warehouse" file="rack" />
</x-layouts.admin>
