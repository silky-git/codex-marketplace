<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.adjustments', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.adjustments', 2) }}"
        icon="rule"
        route="inventory.adjustments.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-inventory-adjustments')
            <x-link href="{{ route('inventory.adjustments.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.adjustments', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-inventory-transfer-orders')
                <x-dropdown.link href="{{ route('import.create', ['inventory', 'adjustments']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{route('inventory.adjustments.export')}}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($adjustments->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\Adjustment"
                    bulk-action="Modules\Inventory\BulkActions\Adjustments"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                {{ trans_choice('general.numbers', 1) }}
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans_choice('inventory::general.warehouses', 1) }}
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans('inventory::transferorders.reason') }}
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('general.date') }}
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($adjustments as $item)
                            <x-table.tr href="{{ route('inventory.adjustments.show', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->adjustment_number }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    {{ $item->warehouse->name }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    {{ $item->reason }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    <x-date date="{{ $item->date }}" />
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$adjustments" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="adjustments" docs-category="inventory" import-route="{{ route('import.create', ['inventory', 'adjustments']) }}" />
        @endif
    </x-slot>

    <x-script folder="inventory" file="adjustments" />
</x-layouts.admin>

