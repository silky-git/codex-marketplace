<div id="tooltip-pack-units-{{ $item->id }}" role="tooltip"
    class="w-60 inline-block absolute left-0 z-10 text-sm font-medium rounded-lg border border-gray-200 shadow-sm whitespace-nowrap tooltip-content transition-visible bg-lilac-900 border-none text-black p-6 cursor-auto opacity-0 invisible">
    <div
        class="absolute w-2 h-2 inset-y-1/2 -right-1 before:content-[' '] before:absolute before:w-2 before:h-2 before:bg-lilac-900 before:border-gray-200 before:transform before:rotate-45 before:border before:border-t-0 before:border-l-0 data-popper-arrow">
    </div>

    <ul>
        @foreach ($item->pack_units as $each_item)
            <li class="relative flex flex-col text-sm mb-2">
                <div class="inline-flex justify-between mr-2">
                    <span class="font-bold">{{ $each_item->name }}</span>
                    <span class="uppercase font-bold text-right"> {{ $each_item->uom }} </span>
                </div>
                <div class="flex">
                    <x-table>
                        <x-table.tbody>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden  sm:table-cell w-1/2">
                                    {{ trans('warehouse::fulfillments.columns.height') }}
                                </x-table.th>
                                <x-table.th class="hidden  sm:table-cell w-1/2">
                                    {{ $each_item->height }}
                                </x-table.th>
                            </x-table.tr>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ trans('warehouse::fulfillments.columns.width') }}
                                </x-table.th>
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ $each_item->width }}
                                </x-table.th>
                            </x-table.tr>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ trans('warehouse::fulfillments.columns.length') }}
                                </x-table.th>
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ $each_item->length }}
                                </x-table.th>
                            </x-table.tr>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ trans('warehouse::fulfillments.columns.weight') }}
                                </x-table.th>
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ $each_item->weight }}
                                </x-table.th>
                            </x-table.tr>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    {{ trans('warehouse::fulfillments.columns.is_fragile') }}
                                </x-table.th>
                                <x-table.th class="hidden text-center sm:table-cell w-1/2">
                                    @if ($each_item->is_fragile == 1)
                                        <span
                                            class="px-1.5 py-1 text-xs font-medium rounded-xl bg-green text-text-status-draft">
                                            {{ trans('general.yes') }}
                                        </span>
                                    @else
                                        <span
                                            class="px-1.5 py-1 text-xs font-medium rounded-xl bg-gray-200 text-text-status-draft">
                                            {{ trans('general.no') }}
                                        </span>
                                    @endif
                                </x-table.th>
                            </x-table.tr>
                        </x-table.tbody>
                    </x-table>
                </div>
            </li>
        @endforeach
    </ul>
</div>
