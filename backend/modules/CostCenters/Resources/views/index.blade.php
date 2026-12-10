<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('cost-centers::general.title', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('cost-centers::general.title', 2) }}" icon="balance"
        route="cost-centers.cost-centers.index"></x-slot>

    <x-slot name="buttons">
        @can('create-cost-centers-main')
            <x-link href="{{ route('cost-centers.cost-centers.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('cost-centers::general.title', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-cost-centers-main')
                <x-dropdown.link href="{{ route('import.create', ['cost-centers', 'cost-centers']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('cost-centers.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">

        <x-index.container>
            {{-- @if ($cost_centers->count()) --}}
                <x-index.search search-string="Modules\CostCenters\Models\CostCenter"
                    bulk-action="Modules\CostCenters\BulkActions\CostCenters" />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-1/12 ltr:pr-6 rtl:pl-6 ltr:text-left rtl:text-right py-3 text-xs font-medium text-black tracking-wider" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>
                            <x-table.th class="w-2/12">{{ trans('general.code') }}</x-table.th>
                            <x-table.th class="w-4/12">{{ trans('general.name') }}</x-table.th>
                            {{-- <x-table.th class="w-2/12" kind="amount">{{ trans('general.balance') }}</x-table.th> --}}
                        </x-table.tr>
                    </x-table.thead>
                    <x-table.tbody>
                        @foreach ($cost_centers as $cost_center)
                            <x-table.tr href="{{ route('cost-centers.cost-centers.edit', $cost_center->id) }}"
                                class="relative flex items-center border-b hover:bg-gray-100 px-1 group transition-[height]">
                                <x-table.td class="w-1/12 ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $cost_center->id }}"
                                        name="{{ $cost_center->name }}" />
                                </x-table.td>
                                <x-table.td class="w-2/12">
                                    @if ($cost_center->children->count() > 0)
                                        <div class="flex items-center">
                                            {{ $cost_center->code }}

                                            <button type="button" class="leading-none align-text-top"
                                                node="child-{{ $cost_center->id }}"
                                                onClick="toggleSub('child-{{ $cost_center->id }}', event)">
                                                <span
                                                    class="material-icons transform transition-all rotate-90 text-lg leading-none">navigate_next</span>
                                            </button>
                                        </div>
                                    @else
                                        {{ $cost_center->code }}
                                    @endif
                                </x-table.td>
                                <x-table.td class="w-4/12">
                                    {{ $cost_center->name }}

                                    @if (!$cost_center->enabled)
                                        <x-index.disable
                                            text="{{ trans_choice('double-entry::general.chart_of_accounts', 1) }}" />
                                    @endif

                                </x-table.td>
                                {{-- <x-table.td class="w-2/12" kind="amount">
                                    0
                                </x-table.td> --}}
                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$cost_center" />
                                </x-table.td>
                            </x-table.tr>
                            @foreach ($cost_center->children as $sub_cost_center)
                                @include('cost-centers::sub_cost_center', [
                                    'parent_cost_center' => $cost_center,
                                    'sub_cost_center' => $sub_cost_center,
                                    'tree_level' => 1,
                                ])
                            @endforeach
                        @endforeach
                    </x-table.tbody>
                </x-table>
            {{-- @else
                <x-empty-page page="cost-centers" group="cost-centers" />
            @endif --}}

        </x-index.container>


    </x-slot>

    <x-script file="cost-center/cost-center" />
</x-layouts.admin>
