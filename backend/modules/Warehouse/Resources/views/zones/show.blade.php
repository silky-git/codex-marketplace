<x-layouts.admin>
    <x-slot name="title">
        {{ $zone->name }}
    </x-slot>

    <x-slot name="favorite" title="{{ $zone->name }}" icon="warehouses" :route="['warehouse.zones.show', $zone->id]"></x-slot>

    <x-slot name="buttons">
        @can('update-warehouse-zones')
            <x-link href="{{ route('warehouse.zones.edit', $zone->id) }}">
                {{ trans('general.edit') }}
            </x-link>

        @endcan
    </x-slot>

    <x-slot name="content">
        <x-show.container>

            <x-show.content>
                <x-show.content.left>
                    @if ($zone->warehouse)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::zones.fields.warehouse_id') }}</div>
                            <span>{{ $zone->warehouse->name }}</span>
                        </div>
                    @endif

                    @if ($zone->name)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('general.name') }}</div>
                            <span>{{ $zone->name }}</span>
                        </div>
                    @endif

                    @if ($zone->code)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('general.code') }}</div>
                            <span>{{ $zone->code }}</span>
                        </div>
                    @endif

                    {{-- <div class="flex flex-col mb-5 text-sm">
                        <div class="font-medium">{{ trans('warehouse::warehouses.total_item') }}</div>
                        <span>{{ $zone->shelves->count(); }}</span>
                    </div> --}}

                    @if ($zone->description)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('general.description') }}</div>
                            <span>{{ $zone->description }}</span>
                        </div>
                    @endif

                    @if ($zone->address)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('general.address') }}</div>
                            <span>{{ $zone->address }}</span>
                        </div>
                    @endif
                </x-show.content.left>

            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script folder="warehouse" file="zone" />
</x-layouts.admin>
