<div id="tooltip-timeline-{{ $item->id }}" role="tooltip"
    class="w-60 inline-block absolute left-0 z-10 text-sm font-medium rounded-lg border border-gray-200 shadow-sm whitespace-nowrap tooltip-content transition-visible bg-lilac-900 border-none text-black p-6 cursor-auto opacity-0 invisible">
    <div
        class="absolute w-2 h-2 inset-y-1/2 -right-1 before:content-[' '] before:absolute before:w-2 before:h-2 before:bg-lilac-900 before:border-gray-200 before:transform before:rotate-45 before:border before:border-t-0 before:border-l-0 data-popper-arrow">
    </div>

    <ol class="relative border-l-2 border-green ml-4">
        @foreach ($item?->timelines as $timeline)
            <li class="mb-5 ml-6">
                <span
                    class="flex absolute -left-3 justify-center items-center w-6 h-6 bg-green rounded-full ring-8 ring-green text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
                <h3 class="mb-1 text-sm font-semibold ml-3 capitalize">
                    {{ trans('warehouse::fulfillments.timelines.' . $timeline?->type) }}
                </h3>
                <time class="block mb-2 text-sm font-normal leading-none text-gray-400 ml-3">
                    {{ $timeline?->created_at }} </time>
            </li>
        @endforeach
    </ol>
</div>
