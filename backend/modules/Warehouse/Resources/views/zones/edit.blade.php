<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('warehouse::zones.name', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="zone" method="PATCH" :route="['warehouse.zones.update', $zone->id]" :model="$zone">
                @include('warehouse::zones.fields')
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="warehouse" file="zone" />
</x-layouts.admin>
