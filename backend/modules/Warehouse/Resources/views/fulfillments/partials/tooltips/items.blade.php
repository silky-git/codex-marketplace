<div id="tooltip-information-{{ $item->id }}" role="tooltip"
    class="w-60 inline-block absolute left-0 z-10 text-sm font-medium rounded-lg border border-gray-200 shadow-sm whitespace-nowrap tooltip-content transition-visible bg-lilac-900 border-none text-black p-6 cursor-auto opacity-0 invisible">
    <div
        class="absolute w-2 h-2 inset-y-1/2 -right-1 before:content-[' '] before:absolute before:w-2 before:h-2 before:bg-lilac-900 before:border-gray-200 before:transform before:rotate-45 before:border before:border-t-0 before:border-l-0 data-popper-arrow">
    </div>

    <ul>
        @foreach ($item->items as $each_item)
            <li class="relative flex justify-between text-sm mb-2">
                <div class="flex mr-2">
                    <span class="font-bold">{{ $each_item->name }}</span>
                </div>
                <div class="flex">
                    <span> {{ $each_item->picked_quantity }} / {{ $each_item->quantity }}</span>
                </div>
            </li>
        @endforeach
    </ul>
</div>
