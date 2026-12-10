<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('marketplace::general.order', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('marketplace::general.order', 2) }}" icon="warehouses"
        route="inventory.warehouses.index"></x-slot>

    {{-- <x-slot name="buttons">
        @can('create-inventory-warehouses')
            <x-link href="{{ route('inventory.warehouses.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('marketplace::general.order', 1)]) }}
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
    </x-slot> --}}

    <x-slot name="content">

        @if ($orders->count() || request()->get('search', false))



                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">

                            <x-table.th class="hidden w-4/12 sm:table-cell">
                                <x-sortablelink column="location"
                                    title="{{ trans('marketplace::general.location') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="email" title="{{ trans('general.email') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="phone" title="{{ trans('general.phone') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                <x-sortablelink column="status" title="{{ trans('marketplace::general.status') }}" />
                            </x-table.th>

                            <x-table.th class="hidden w-2/12 sm:table-cell">
                                {{ trans('inventory::warehouses.total_item') }}
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($orders as $order)
                            <x-table.tr data-table-list
                                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">

                                <x-table.td class="hidden w-4/12 sm:table-cell">
                                    {{ !empty($order->location) ? $order->location : trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ !empty($order->billing_email) ? $order->billing_email : trans('general.na') }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $order->billing_phone }}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 capitalize sm:table-cell">
                                    {{-- {{ Modules\Marketplace\Helpers\Order::STATUS[$order->status] ?? trans('general.na') }} --}}
                                </x-table.td>

                                <x-table.td class="hidden w-2/12 sm:table-cell">
                                    {{ $order->items->count() }}
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$order" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$orders" />

        @endif

    </x-slot>

</x-layouts.admin>
