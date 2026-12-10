<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('warehouse::binLocations.name', 1) . ' ' . $binLocation->code }}
    </x-slot>

    <x-slot name="buttons">
        <x-dropdown id="item-show">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('update-warehouse-shelves')
                <x-dropdown.link href="{{ route('warehouse.bin-locations.edit', $binLocation->id) }}">
                    {{ trans('general.edit') }}
                </x-dropdown.link>
            @endcan
            <x-dropdown.link href="{{ route('warehouse.bin-locations.print-barcode', $binLocation->id) }}">
                {{ trans('warehouse::general.print_barcode') }}
            </x-dropdown.link>

        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        <x-show.container>

            <x-show.content>
                <x-show.content.left>
                    @if ($binLocation->shelve)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::binLocations.fields.shelve_id') }}</div>
                            <span>{{ $binLocation->shelve->code }}</span>
                        </div>
                    @endif

                    @if ($binLocation->code)
                        @stack('item_barcode_start')
                        <div class="flex flex-col mb-2 text-sm">
                            <div class="font-medium">{{ trans('warehouse::shelves.fields.code') }}</div>
                        </div>
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">
                                <img src="{{ $barcode ? Storage::url($barcode->id) : asset('img/barcode/code_39.png') }}"
                                    class="image-style">
                            </div>

                            <span>{{ $binLocation->code ?? 'brcd123456789' }}</span>
                        </div>
                        @stack('item_barcode_end')
                    @endif

                    @if ($binLocation->width)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::binLocations.fields.width') }}</div>
                            <span>{{ $binLocation->width }}</span>
                        </div>
                    @endif

                    @if ($binLocation->length)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::binLocations.fields.length') }}</div>
                            <span>{{ $binLocation->length }}</span>
                        </div>
                    @endif

                    @if ($binLocation->height)
                        <div class="flex flex-col mb-5 text-sm">
                            <div class="font-medium">{{ trans('warehouse::binLocations.fields.height') }}</div>
                            <span>{{ $binLocation->height }}</span>
                        </div>
                    @endif

                    <div class="flex flex-col mb-5 text-sm">
                        <div class="font-medium">{{ trans('warehouse::binLocations.fields.is_active') }}</div>
                        <span>{{ Modules\Warehouse\Helpers\BinLocation::ACTIVATION[$binLocation->is_active] }}</span>
                    </div>

                </x-show.content.left>

                <x-show.content.right>
                    <x-tabs active="items">
                        <x-slot name="navs">
                            <x-tabs.nav id="items" name="{{ trans_choice('inventory::general.items', 1) }}" active
                                class="relative px-8 pb-2 text-sm text-center text-black transition-all border-b cursor-pointer swiper-slide" />
                        </x-slot>
                        <x-slot name="content">
                            <x-tabs.tab id="items">
                                <x-table>
                                    <x-table.thead>
                                        <x-table.tr class="flex items-center px-1">
                                            <x-table.th class="w-4/12 sm:w-4/12">
                                                <x-sortablelink column="name"
                                                    title="{{ trans_choice('general.name', 1) }}" />
                                            </x-table.th>

                                            <x-table.th class="hidden w-3/12 sm:table-cell">
                                                {{ trans_choice('inventory::general.warehouses', 1) }}
                                            </x-table.th>

                                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                                {{ trans('invoices.quantity') }}
                                            </x-table.th>
                                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                                {{ trans('general.created_date') }}
                                            </x-table.th>
                                        </x-table.tr>
                                    </x-table.thead>

                                    <x-table.tbody>
                                        @foreach ($binLocation->items as $item)
                                            <x-table.tr data-table-list
                                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                                <x-table.td class="w-4/12 sm:w-4/12">
                                                    <a href="{{ route('inventory.items.show', $item->item_id) }}"
                                                        class="border-b border-black border-dashed">{{ $item->item_name ?? '---' }}</a>
                                                </x-table.td>

                                                <x-table.td class="hidden w-3/12 sm:table-cell">
                                                    <a href="{{ route('inventory.warehouses.show', [$item->warehouse_id]) }}"
                                                        class="border-b border-black border-dashed">{{ $item->warehouse->name }}</a>
                                                </x-table.td>

                                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                                    {{ $item->item_quantity }}
                                                </x-table.td>

                                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                                    <x-date date="{{ $item->created_at }}" />
                                                </x-table.td>
                                            </x-table.tr>
                                        @endforeach
                                    </x-table.tbody>
                                </x-table>

                            </x-tabs.tab>
                        </x-slot>
                    </x-tabs>
                </x-show.content.right>

            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script folder="warehouse" file="binLocation" />
</x-layouts.admin>
