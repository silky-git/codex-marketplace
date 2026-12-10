<x-layouts.admin>
    <x-slot name="title">
        {{ $rack->code }}
    </x-slot>

    <x-slot name="favorite" title="{{ $rack->name }}" icon="warehouses" :route="['warehouse.zones.show', $rack->id]"></x-slot>

    <x-slot name="buttons">
        @can('update-warehouse-racks')
            <x-link href="{{ route('warehouse.racks.edit', $rack->id) }}">
                {{ trans('general.edit') }}
            </x-link>

        @endcan
    </x-slot>

    <x-slot name="content">
        <x-show.container>

            <x-show.content>
                <x-show.content.left>
                    @if ($rack->warehouse)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::zones.fields.warehouse_id') }}</div>
                            <span>{{ $rack->warehouse->name }}</span>
                        </div>
                    @endif

                    @if ($rack->zone)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::racks.fields.zone_id') }}</div>
                            <span>{{ $rack->zone->name }}</span>
                        </div>
                    @endif


                    @if ($rack->code)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('general.code') }}</div>
                            <span>{{ $rack->code }}</span>
                        </div>
                    @endif

                    @if ($rack->width)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::racks.fields.width') }}</div>
                            <span>{{ $rack->width }}</span>
                        </div>
                    @endif

                    @if ($rack->lenght)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::racks.fields.length') }}</div>
                            <span>{{ $rack->lenght }}</span>
                        </div>
                    @endif

                    @if ($rack->height)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::racks.fields.height') }}</div>
                            <span>{{ $rack->height }}</span>
                        </div>
                    @endif

                </x-show.content.left>

            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script folder="warehouse" file="rack" />
</x-layouts.admin>
