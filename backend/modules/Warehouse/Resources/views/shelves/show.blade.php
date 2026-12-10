<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('warehouse::shelves.name', 1) . ' ' . $shelve->code }}
    </x-slot>

    <x-slot name="favorite" title="{{ $shelve->name }}" icon="warehouses" :route="['warehouse.shelves.show', $shelve->id]"></x-slot>

    <x-slot name="buttons">
        <x-dropdown id="item-show">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('update-warehouse-shelves')
                <x-dropdown.link href="{{ route('warehouse.shelves.edit', $shelve->id) }}">
                    {{ trans('general.edit') }}
                </x-dropdown.link>
            @endcan
            <x-dropdown.link href="{{ route('warehouse.shelves.print-barcode', $shelve->id) }}">
                {{ trans('warehouse::general.print_barcode') }}
            </x-dropdown.link>

        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        <x-show.container>

            <x-show.content>
                <x-show.content.left>
                    @if ($shelve->zone)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.zone_id') }}</div>
                            <span>{{ $shelve->zone->code }}</span>
                        </div>
                    @endif

                    @if ($shelve->color)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">
                                {{ trans('warehouse::shelves.fields.color') }}
                                <span class="material-icons text-{{ $shelve->color }}">circle
                                </span>
                            </div>
                            <span>{{ $shelve->color }}</span>
                        </div>
                    @endif

                    @if ($shelve->width)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.width') }}</div>
                            <span>{{ $shelve->width }}</span>
                        </div>
                    @endif

                    @if ($shelve->length)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.length') }}</div>
                            <span>{{ $shelve->length }}</span>
                        </div>
                    @endif

                    @if ($shelve->height)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.height') }}</div>
                            <span>{{ $shelve->height }}</span>
                        </div>
                    @endif

                    @if ($shelve->rack)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.rack') }}</div>
                            <span>{{ $shelve->rack->code }}</span>
                        </div>
                    @endif

                    @if ($shelve->bay)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.bay') }}</div>
                            <span>{{ $shelve->bay }}</span>
                        </div>
                    @endif

                    @if ($shelve->level)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.level') }}</div>
                            <span>{{ $shelve->level }}</span>
                        </div>
                    @endif

                    @if ($shelve->position)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.position') }}</div>
                            <span>{{ $shelve->position }}</span>
                        </div>
                    @endif

                    @stack('item_barcode_start')
                    @if ($shelve->code)
                        <div class="flex flex-col mb-2 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.code') }}</div>
                        </div>
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">
                                <img src="{{ $barcode ? Storage::url($barcode->id) : asset('modules/Inventory/Resources/assets/img/barcode/code_128.png') }}"
                                    class="image-style">
                            </div>
                            <span>{{ $shelve->code ?? 'brcd123456789' }}</span>
                        </div>
                    @endif
                    @stack('item_barcode_end')

                </x-show.content.left>

            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script folder="warehouse" file="shelve" />
</x-layouts.admin>
