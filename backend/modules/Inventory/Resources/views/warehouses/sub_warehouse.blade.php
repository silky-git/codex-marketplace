@if ($sub_warehouse->sub_warehouses)
    <x-table.tr data-collapse="child-{{ $parent_warehouse->id }}" data-animation class="relative flex items-center hover:bg-gray-100 px-1 group border-b transition-all collapse-sub" >
        <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
            <x-index.bulkaction.single id="{{ $sub_warehouse->id }}" name="{{ $sub_warehouse->name }}" />
        </x-table.td>

        <x-table.td class="w-5/12 ltr:pr-6 rtl:pl-6 py-4 ltr:text-left rtl:text-right whitespace-nowrap text-sm font-medium text-black truncate" style="padding-left: {{ $tree_level * 15 }}px;">
            @if ($sub_warehouse->sub_warehouses->count())
                <div class="flex items-center font-bold">
                    <span class="material-icons transform mr-1 text-lg leading-none">subdirectory_arrow_right</span>

                    {{ $sub_warehouse->name }}

                    <x-tooltip id="tooltip-category-{{ $parent_warehouse->id }}" placement="bottom" message="{{ trans('categories.collapse') }}">
                        <button
                            type="button"
                            class="w-4 h-4 flex items-center justify-center mx-2 leading-none align-text-top rounded-lg bg-gray-500 hover:bg-gray-700"
                            node="child-{{ $sub_warehouse->id }}"
                            onClick="toggleSub('child-{{ $sub_warehouse->id }}', event)"
                        >
                            <span class="material-icons transform rotate-90 transition-all text-lg leading-none align-middle text-white">chevron_right</span>
                        </button>
                    </x-tooltip>
                </div>
            @else
                <div class="flex items-center font-bold">
                    <span class="material-icons transform mr-1 text-lg leading-none">subdirectory_arrow_right</span>
                    {{ $sub_warehouse->name }}
                </div>
            @endif

            @if (! $sub_warehouse->enabled)
                <x-index.disable text="{{ trans_choice('general.categories', 1) }}" />
            @endif
        </x-table.td>

        <x-table.td class="w-3/12 hidden sm:table-cell">
            {{ !empty($sub_warehouse->email) ? $sub_warehouse->email : trans('general.na') }}
        </x-table.td>

        <x-table.td class="w-2/12 hidden sm:table-cell">
            {{ $sub_warehouse->phone }}
        </x-table.td>

        <x-table.td class="w-2/12 hidden sm:table-cell">
            {{ $sub_warehouse->items->count() }}
        </x-table.td>

        <x-table.td class="p-0" override="class">
            <x-table.actions :model="$sub_warehouse" />
        </x-table.td>
    </x-table.tr>

    @php
        $parent_warehouse = $sub_warehouse;
        $tree_level++;
    @endphp
    @foreach($sub_warehouse->sub_warehouses as $sub_warehouse)
        @include('inventory::warehouses.sub_warehouse', ['parent_warehouse' => $parent_warehouse, 'sub_warehouse' => $sub_warehouse, 'tree_level' => 1])
    @endforeach
@endif
