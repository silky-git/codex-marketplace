@if ($sub_cost_center->children)
    @if ($loop->first)
        <x-table.tr href="{{ route('double-entry.chart-of-accounts.index') }}"
            class="relative flex items-center border-b hover:bg-gray-100 px-1 group transition-height collapse-sub"
            data-collapse="child-{{ $parent_cost_center->id }}">
            <x-table.td class="w-1/12 pr-10 hidden-mobile">
            </x-table.td>
            <x-table.td class="w-2/12" style="padding-left: {{ $tree_level * 25 }}px;">
                <div class="flex items-center">
                    <span class="material-icons transform mr-1 text-lg leading-none">subdirectory_arrow_right</span>
                    {{ $parent_cost_center->code }}
                </div>
            </x-table.td>
            <x-table.td class="w-7/12" style="padding-left: {{ $tree_level * 25 }}px;">
                {!! $parent_cost_center->name !!}

                @if (!$parent_cost_center->enabled)
                    <x-index.disable text="{{ trans_choice('double-entry::general.chart_of_accounts', 1) }}" />
                @endif
            </x-table.td>
            {{-- <x-table.td class="w-2/12" kind="amount">
                0
            </x-table.td> --}}
        </x-table.tr>
    @endif

    <x-table.tr href="{{ route('cost-centers.cost-centers.edit', $sub_cost_center->id) }}"
        class="relative flex items-center border-b hover:bg-gray-100 px-1 group transition-height collapse-sub"
        data-collapse="child-{{ $parent_cost_center->id }}">
        <x-table.td class="w-1/12 ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
            <x-index.bulkaction.single id="{{ $sub_cost_center->id }}" name="{{ $sub_cost_center->name }}" />
        </x-table.td>
        <x-table.td class="w-2/12" style="padding-left: {{ $tree_level * 25 }}px;">
            <div class="flex items-center">
                @if ($sub_cost_center->children->count() > 0)
                    <span class="material-icons transform mr-1 text-lg leading-none">subdirectory_arrow_right</span>
                    {{ $sub_cost_center->code }}
                    <button type="button" class="leading-none" node="child-{{ $sub_cost_center->id }}"
                        onClick="toggleSub('child-{{ $sub_cost_center->id }}', event)">
                        <span
                            class="material-icons transform transition-all rotate-90 text-lg leading-none">navigate_next</span>
                    </button>
                @else
                    <span class="material-icons transform mr-1 text-lg leading-none">subdirectory_arrow_right</span>
                    {{ $sub_cost_center->code }}
                @endif
            </div>
        </x-table.td>
        <x-table.td class="w-7/12" style="padding-left: {{ $tree_level * 25 }}px;">
            {!! $sub_cost_center->name !!}

            @if (!$sub_cost_center->enabled)
                <x-index.disable text="{{ trans_choice('double-entry::general.chart_of_accounts', 1) }}" />
            @endif
        </x-table.td>
        {{-- <x-table.td class="w-2/12" kind="amount">
            0
        </x-table.td> --}}

        <x-table.td class="p-0" override="class">
            <x-table.actions :model="$sub_cost_center" />
        </x-table.td>
    </x-table.tr>

    @php
        $p_cost_center = $sub_cost_center;
        $tree_level++;
    @endphp
    @foreach ($sub_cost_center->children as $s_cost_center)
        @include('cost-centers::sub_cost_center', [
            'parent_cost_center' => $p_cost_center,
            'sub_cost_center' => $s_cost_center,
            'tree_level' => $tree_level,
        ])
    @endforeach
@endif
