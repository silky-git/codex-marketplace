<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.transfer_orders', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.transfer_orders', 2) }}"
        icon="local_shipping"
        route="inventory.transfer_orders.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-inventory-transfer-orders')
            <x-link href="{{ route('inventory.transfer-orders.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.transfer_orders', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-inventory-transfer-orders')
                <x-dropdown.link href="#">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="#">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($transfer_orders->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\TransferOrder"
                    bulk-action="Modules\Inventory\BulkActions\TransferOrders"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-4/12 sm:w-3/12">
                                <x-slot name="first">
                                    <x-sortablelink column="date" title="{{ trans('general.date') }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="transfer_order_number" title="{{ trans_choice('general.numbers', 1) }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="status" title="{{ trans_choice('general.statuses', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-4/12 sm:w-3/12">
                                <x-slot name="first">
                                    <x-sortablelink column="source_warehouse_id" title="{{ trans('inventory::transferorders.source') }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="destination_warehouse_id" title="{{ trans('inventory::transferorders.destination') }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="transfer_order" title="{{ trans_choice('inventory::general.transfer_orders', 1) }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($transfer_orders as $item)
                            <x-table.tr href="{{ route('inventory.transfer-orders.show', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-4/12 sm:w-3/12">
                                    <x-slot name="first" class="flex items-center font-bold" override="class">
                                        <x-date date="{{ $item->date }}" />
                                    </x-slot>
                                    <x-slot name="second" class="font-normal truncate" override="class">
                                        {{ $item->transfer_order_number }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    <span class="inline-block w-[40px] text-center px-2.5 py-1 text-xs font-medium rounded-xl {{ $item->status_label }}">
                                        {{ trans('inventory::transferorders.' . $item->status) }}
                                    </span>
                                </x-table.td>

                                <x-table.td class="w-4/12 sm:w-3/12">
                                    <x-slot name="first" class="flex items-center font-bold" override="class">
                                        {{ $item->source_warehouse->name }}
                                    </x-slot>
                                    <x-slot name="second" class="font-normal truncate" override="class">
                                        {{ $item->destination_warehouse->name }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->transfer_order }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$transfer_orders" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="transfer-orders" docs-category="inventory" title="{{ trans_choice('inventory::general.transfer_orders', 1) }}" />
        @endif
    </x-slot>

    <x-script folder="Inventory" file="transfer_orders" />
</x-layouts.admin>
