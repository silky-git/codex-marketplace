@if ($warehouse_module_enabled && !is_null($item->getBinLocationDetails()))
    <div class="w-20 font-normal group" data-tooltip-target="tooltip-binlocation-information-{{ $item->id }}"
        data-tooltip-placement="left" override="class">
        {{ $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') ? $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') : 0 }}
        <div class="w-28 absolute h-10 -ml-12 -mt-6"></div>
        <div id="tooltip-binlocation-information-{{ $item->id }}" role="tooltip"
            class="w-60 inline-block absolute left-0 z-10 text-sm font-medium rounded-lg border border-gray-200 shadow-sm whitespace-nowrap tooltip-content transition-visible bg-lilac-900 border-none text-black p-6 cursor-auto opacity-0 invisible">
            <div
                class="absolute w-2 h-2 inset-y-1/2 -right-1 before:content-[' '] before:absolute before:w-2 before:h-2 before:bg-lilac-900 before:border-gray-200 before:transform before:rotate-45 before:border before:border-t-0 before:border-l-0 data-popper-arrow">
            </div>

            @if (count($item->getBinLocationDetails()) > 0)
                @foreach ($item->getBinLocationDetails() as $bin_details)
                    <ul class="my-3">
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold">{{ trans_choice('warehouse::general.name', 1) }}</span>
                            </div>
                            <div class="flex">
                                <span> {{ $bin_details?->bin?->warehouse?->name }}</span>
                            </div>
                        </li>
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold">{{ trans_choice('warehouse::shelves.name', 1) }}</span>
                            </div>
                            <div class="flex">
                                <span> {{ $bin_details?->bin?->shelve?->code }}</span>
                            </div>
                        </li>
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold">{{ trans_choice('warehouse::binLocations.name', 1) }}</span>
                            </div>
                            <div class="flex">
                                <span> {{ $bin_details?->bin?->code }}</span>
                            </div>
                        </li>
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold">{{ trans('inventory::general.stock') }}</span>
                            </div>
                            <div class="flex">
                                <span> {{ $bin_details->quantity }}</span>
                            </div>
                        </li>
                    </ul>
                    <hr class="border-2 border-white">
                @endforeach
            @else
                @if (!is_null($item->getWarehouseDetails()) && count($item->getWarehouseDetails()) > 0)
                    @foreach ($item->getWarehouseDetails() as $warehouseDetail)
                        <ul class="my-3">
                            <li class="relative flex justify-between text-sm mb-2">
                                <div class="flex mr-2">
                                    <span class="font-bold">{{ trans_choice('warehouse::general.name', 1) }}</span>
                                </div>
                                <div class="flex">
                                    <span> {{ $warehouseDetail?->warehouse?->name }}</span>
                                </div>
                            </li>
                            <li class="relative flex justify-between text-sm mb-2">
                                <div class="flex mr-2">
                                    <span class="font-bold"> {{ trans('inventory::general.stock') }} </span>
                                </div>
                                <div class="flex">
                                    <span>
                                        {{ $warehouseDetail->opening_stock ?? 0 }}</span>
                                </div>
                            </li>
                        </ul>
                        <hr class="border-2 border-white">
                    @endforeach
                @else
                    <ul class="my-3">
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold">{{ trans_choice('warehouse::general.name', 1) }}</span>
                            </div>
                            <div class="flex">
                                <span> {{ trans('general.na') }} </span>
                            </div>
                        </li>
                        <li class="relative flex justify-between text-sm mb-2">
                            <div class="flex mr-2">
                                <span class="font-bold"> {{ trans('inventory::general.stock') }} </span>
                            </div>
                            <div class="flex">
                                <span>
                                    {{ $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') ? $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') : 0 }}
                                </span>
                            </div>
                        </li>
                    </ul>
                @endif
            @endif
        </div>
    </div>
@else
    {{ $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') ? $item->inventory()->whereIn('warehouse_id',$userWarehouses)->sum('opening_stock') : 0 }}
@endif
