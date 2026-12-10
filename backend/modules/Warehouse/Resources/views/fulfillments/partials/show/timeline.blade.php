<div class="pt-4">
    <ul class="list-none relative border-l-2 ml-8 mt-3">
        @foreach ($fulfillment->timelines as $timeline)
            <li class="mb-5 ml-6">
                <span
                    class="flex absolute -left-4 justify-center items-center w-6 h-6 bg-green rounded-full ring-8 ring-green text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
                <h3 class="mb-1 text-sm font-semibold ml-3 capitalize">
                    {{ trans('warehouse::fulfillments.timelines.' . $timeline->type) }}
                </h3>
                <time class="block mb-2 text-sm font-normal leading-none text-gray-400 ml-3">
                    {{ \Carbon\Carbon::create($timeline->created_at)->format('l jS \of F Y h:i:s A') }}
                </time>
            </li>
        @endforeach
    </ul>
</div>
