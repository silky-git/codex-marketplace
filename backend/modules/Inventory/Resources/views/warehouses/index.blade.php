<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.warehouses', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('inventory::general.warehouses', 2) }}" icon="warehouses"
        route="inventory.warehouses.index"></x-slot>

    <x-slot name="buttons">
        @can('create-inventory-warehouses')
            <x-link href="{{ route('inventory.warehouses.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.warehouses', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-inventory-warehouses')
                <x-dropdown.link href="{{ route('import.create', ['inventory', 'warehouses']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('inventory.warehouses.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($warehouses->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search search-string="Modules\Inventory\Models\Warehouse"
                    bulk-action="Modules\Inventory\BulkActions\Warehouses" />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-5/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="category.name" title="{{ trans('general.email') }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="phone" title="{{ trans('general.phone') }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('inventory::warehouses.total_item') }}
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($warehouses as $item)
                            @if (isset($item->parentWarehouse))
                                @continue;
                            @endif
                            @php
                                $tooltip = '';

                                if ($item->id == setting('inventory.default_warehouse')) {
                                    $tooltip = 'hidden';
                                }

                            @endphp

                            <x-table.tr href="{{ route('inventory.warehouses.show', $item->id) }}" data-table-list
                                class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-5/12 hidden sm:table-cell">
                                    <x-slot name="first" class="flex">

                                        @if ($item->sub_warehouses->count())
                                            <div class="flex items-center font-bold">
                                                {{ $item->name }}

                                                <x-tooltip id="tooltip-warehouse-{{ $item->id }}"
                                                    placement="bottom" message="{{ trans('categories.collapse') }}">
                                                    <button type="button"
                                                        class="w-4 h-4 flex items-center justify-center mx-2 leading-none align-text-top rounded-lg bg-gray-500 hover:bg-gray-700"
                                                        node="child-{{ $item->id }}"
                                                        onClick="toggleSub('child-{{ $item->id }}', event)">
                                                        <span
                                                            class="material-icons transform rotate-90 transition-all text-lg leading-none align-middle text-white">chevron_right</span>
                                                    </button>
                                                </x-tooltip>
                                            </div>
                                        @else
                                            <span class="font-bold">
                                                {{ $item->name }}
                                            </span>
                                        @endif

                                        @if (setting('inventory.default_warehouse') == $item->id)
                                            <x-index.default text="{{ trans('inventory::warehouses.default') }}" />
                                        @endif
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    {{ !empty($item->email) ? $item->email : trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->phone }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->items->count() }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>

                            @foreach ($item->sub_warehouses as $sub_warehouse)
                                @include('inventory::warehouses.sub_warehouse', [
                                    'parent_warehouse' => $item,
                                    'sub_warehouse' => $sub_warehouse,
                                    'tree_level' => 1,
                                ])
                            @endforeach
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$warehouses" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="warehouses" docs-category="inventory" />
        @endif
    </x-slot>

    <x-script alias="inventory" file="warehouses" />
</x-layouts.admin>
