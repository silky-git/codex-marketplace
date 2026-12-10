<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('warehouse::shelves.name', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('warehouse::shelves.name', 2) }}" icon="layers"
        route="warehouse.shelves.index"></x-slot>

    <x-slot name="buttons">
        @can('create-warehouse-shelves')
            <x-link href="{{ route('warehouse.shelves.create') }}" kind="primary">
                {{ trans('general.title.new', ['type' => trans_choice('warehouse::shelves.name', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-warehouse-shelves')
                <x-dropdown.link href="{{ route('import.create', ['warehouse', 'shelves']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('warehouse.shelves.export') }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($shelves->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search search-string="Modules\Warehouse\Models\WarehouseShelve"
                    bulk-action="Modules\Warehouse\BulkActions\Shelves" />
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="hidden ltr:pr-6 rtl:pl-6 sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="hidden w-4/12 sm:table-cell">
                                <x-sortablelink column="code" title="{{ trans('warehouse::shelves.fields.code') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="zone_id"
                                    title="{{ trans('warehouse::shelves.fields.zone_id') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="status"
                                    title="{{ trans('warehouse::shelves.fields.status') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="status"
                                    title="{{ trans('warehouse::shelves.fields.color') }}" />
                            </x-table.th>

                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($shelves as $item)
                            <x-table.tr href="{{ route('warehouse.shelves.show', $item->id) }}" data-table-list
                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                                <x-table.td class="hidden ltr:pr-6 rtl:pl-6 sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->code }}" />
                                </x-table.td>

                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    <x-slot name="first" class="flex">
                                        {{ $item->code ?? trans('general.na') }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $item->zone->code ?? trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    <span class="inline-block w-16 text-center px-3 py-1 rounded-lg text-sm {{ Modules\Warehouse\Helpers\Shelve::getStatusClass($item->status) }}">
                                        {{ Modules\Warehouse\Helpers\Shelve::STATUS[$item->status] ?? trans('general.na') }}
                                    </span>

                                </x-table.td>


                                <x-table.td class="relative w-2/12">
                                    <span class="material-icons text-{{ $item->color }}" class="text-3xl" style="color:{{ $item->color }};">circle</span>
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$shelves" />
            </x-index.container>
        @else
            <x-empty-page group="warehouse" page="shelves" docs-category="warehouse" />
        @endif
    </x-slot>

    <x-script folder="warehouse" file="shelve" />
</x-layouts.admin>
