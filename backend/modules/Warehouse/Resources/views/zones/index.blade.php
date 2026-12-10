<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('warehouse::zones.name', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('warehouse::zones.name', 2) }}" icon="location_on"
        route="warehouse.zones.index"></x-slot>

    <x-slot name="buttons">
        @can('create-warehouse-zones')
            <x-link href="{{ route('warehouse.zones.create') }}" kind="primary">
                {{ trans('general.title.new', ['type' => trans_choice('warehouse::zones.name', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    {{-- <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-warehouse-zones')
                <x-dropdown.link href="{{ route('import.create', ['warehouse', 'zones']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('warehouse.zones.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot> --}}

    <x-slot name="content">
        @if ($zones->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Warehouse\Models\WarehouseZones"
                    bulk-action="Modules\Warehouse\BulkActions\Zones"
                />
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="hidden ltr:pr-6 rtl:pl-6 sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="hidden w-5/12 sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('warehouse::zones.fields.name') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-3/12 sm:table-cell">
                                <x-sortablelink column="code" title="{{ trans('warehouse::zones.fields.code') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="description" title="{{ trans('warehouse::zones.fields.description') }}" />
                            </x-table.th>
                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="warehouse" title="{{ trans('warehouse::zones.fields.warehouse_id') }}" />
                            </x-table.th>

                            {{-- <x-table.th class="hidden w-2/12 sm:table-cell">
                                {{ trans('warehouse::zones.total_shelves') }}
                            </x-table.th> --}}
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($zones as $item)

                            <x-table.tr href="{{ route('warehouse.zones.show', $item->id) }}" data-table-list
                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                <x-table.td class="hidden ltr:pr-6 rtl:pl-6 sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->code }}" />
                                </x-table.td>

                                <x-table.td class="hidden w-5/12 sm:table-cell">
                                    <x-slot name="first" class="flex">
                                        {{ $item->name ?? trans('general.na')  }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="hidden w-3/12 sm:table-cell">
                                    {{ $item->code ?? trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $item->description ?? trans('general.na')  }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $item->warehouse->name ?? trans('general.na')  }}
                                </x-table.td>

                                {{-- <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $item->shelves->count() }}
                                </x-table.td> --}}

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$zones" />
            </x-index.container>
        @else
            <x-empty-page group="warehouse" page="zones" docs-category="warehouse" />
        @endif
    </x-slot>

    <x-script folder="warehouse" file="zone" />
</x-layouts.admin>
