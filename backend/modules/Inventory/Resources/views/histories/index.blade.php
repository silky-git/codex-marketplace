<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.histories', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.histories', 2) }}"
        icon="history"
        route="inventory.histories.index"
    ></x-slot>

    <x-slot name="content">
        @if ($histories->count())
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\History"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('general.date') }}
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans_choice('general.items', 1) }}
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans_choice('inventory::general.warehouses', 1) }}
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('inventory::general.action') . ' ' . trans_choice('general.types', 1) }}
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans('inventory::general.stock') }}
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($histories as $item)
                            <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    <x-date date="{{ $item->created_at }}" />
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    <a href="{{ route('inventory.items.show', $item->item_id) }}" class="border-black border-b border-dashed">{{ $item->item->name }}</a>
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    <a href="{{ route('inventory.warehouses.show', $item->warehouse_id) }}" class="border-black border-b border-dashed">{{ $item->warehouse->name }}</a>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    <a href="{{ url($item->action_url) }}" class="border-black border-b border-dashed">{{ $item->action_type }}</a>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->quantity }}
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$histories" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page='histories' docs-category='inventory' hide-button-create hide-button-import />
        @endif
    </x-slot>

    <x-script folder="Inventory" file="histories" />
</x-layouts.admin>

