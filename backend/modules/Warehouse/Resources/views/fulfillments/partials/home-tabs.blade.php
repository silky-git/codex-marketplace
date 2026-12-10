<div x-data="{ active: ['all', 'pending', 'picking', 'packing', 'shipping', 'fulfilled'].includes('{{ request()->query('status') }}') ? '{{ request()->query('status') }}' : 'all' }">
    <div class="mt-10 mb-5 overflow-x-auto" override="class">
        <div>
            <ul class="flex items-center">
                @foreach (['all', 'pending', 'picking', 'packing', 'shipping', 'fulfilled'] as $tab)
                    <li class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b tabs-link"
                        id="{{ 'tab-' . $tab }}" data-id="{{ 'tab-' . $tab }}" data-tabs="{{ $tab }}"
                        x-on:click="active = '{{ $tab }}'"
                        @click="selectStatusFilter('{{ request()->url() }}', 'status', '{{ $tab }}')"
                        x-bind:class="active != '{{ $tab }}' ? '' :
                            'active-tabs text-purple border-purple transition-all after:absolute after:w-full after:h-0.5 after:left-0 after:right-0 after:bottom-0 after:bg-purple after:rounded-tl-md after:rounded-tr-md'">
                        <span>
                            {{ trans('warehouse::fulfillments.home_tabs.' . $tab) }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
