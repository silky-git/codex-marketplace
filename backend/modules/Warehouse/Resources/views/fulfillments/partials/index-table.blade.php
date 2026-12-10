<x-table>
    @php
        if (request()->query('status') == 'pending') {
            $column_widths = [
                'number' => 1,
                'name' => 2,
                'type' => 1,
                'warehouse' => 1,
                'created_date' => 2,
                'quantity' => 1,
                'contact_name' => 2,
                'fulfill_date' => 1,
                'items' => 0,
                'picked_quantity' => 0,
                'status' => 0,
                'pack_units' => 0,
            ];
        } elseif (request()->query('status') == 'picking') {
            $column_widths = [
                'number' => 1,
                'name' => 2,
                'type' => 1,
                'warehouse' => 2,
                'created_date' => 2,
                'quantity' => 0,
                'contact_name' => 0,
                'fulfill_date' => 0,
                'items' => 1,
                'picked_quantity' => 1,
                'status' => 2,
                'pack_units' => 0,
            ];
        } elseif (in_array(request()->query('status'), ['packing', 'shipping'])) {
            $column_widths = [
                'number' => 2,
                'name' => 2,
                'type' => 2,
                'warehouse' => 2,
                'created_date' => 2,
                'quantity' => 0,
                'contact_name' => 0,
                'fulfill_date' => 0,
                'items' => 0,
                'picked_quantity' => 0,
                'status' => 1,
                'pack_units' => 1,
            ];
        } else {
            $column_widths = [
                'number' => 2,
                'name' => 2,
                'type' => 2,
                'warehouse' => 2,
                'created_date' => 2,
                'quantity' => 0,
                'contact_name' => 0,
                'fulfill_date' => 0,
                'items' => 0,
                'picked_quantity' => 0,
                'status' => 2,
                'pack_units' => 0,
            ];
        }
    @endphp

    <x-table.thead>
        <x-table.tr class="flex items-center px-1">
            <x-table.th class="hidden {!! 'w-' . $column_widths['number'] . '/12' !!} sm:table-cell">
                <x-sortablelink column="number" title="{{ trans('warehouse::fulfillments.columns.number') }}" />
            </x-table.th>
            <x-table.th class="hidden {!! 'w-' . $column_widths['name'] . '/12' !!} sm:table-cell">
                <x-sortablelink column="name" title="{{ trans('warehouse::fulfillments.columns.name') }}" />
            </x-table.th>
            <x-table.th class="hidden {!! 'w-' . $column_widths['type'] . '/12' !!} sm:table-cell">
                <x-sortablelink column="type" title="{{ trans('warehouse::fulfillments.columns.type') }}" />
            </x-table.th>
            <x-table.th class="hidden {!! 'w-' . $column_widths['warehouse'] . '/12' !!} sm:table-cell">
                <x-sortablelink column="warehouse" title="{{ trans('warehouse::fulfillments.columns.warehouse') }}" />
            </x-table.th>

            @if (!request()->query('status') || request()->query('status') == 'all')
                <x-table.th class="hidden {!! 'w-' . $column_widths['status'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="qty" title="{{ trans('warehouse::fulfillments.columns.status') }}" />
                </x-table.th>
            @endif

            <x-table.th class="hidden {!! 'w-' . $column_widths['created_date'] . '/12' !!} sm:table-cell">
                <x-sortablelink column="created_date"
                    title="{{ trans('warehouse::fulfillments.columns.created_date') }}" />
            </x-table.th>

            @if (request()->query('status') == 'pending')
                <x-table.th class="hidden {!! 'w-' . $column_widths['quantity'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="qty" title="{{ trans('warehouse::fulfillments.columns.qty') }}" />
                </x-table.th>
                <x-table.th class="hidden {!! 'w-' . $column_widths['contact_name'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="contact_name"
                        title="{{ trans('warehouse::fulfillments.columns.contact_name') }}" />
                </x-table.th>
                <x-table.th class="hidden {!! 'w-' . $column_widths['fulfill_date'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="fulfill_date"
                        title="{{ trans('warehouse::fulfillments.columns.fulfill_date') }}" />
                </x-table.th>
            @endif

            @if (request()->query('status') == 'picking')
                <x-table.th class="hidden {!! 'w-' . $column_widths['items'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="items" title="{{ trans('warehouse::fulfillments.columns.items') }}" />
                </x-table.th>
                <x-table.th class="hidden {!! 'w-' . $column_widths['picked_quantity'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="picked_qty"
                        title="{{ trans('warehouse::fulfillments.columns.picked_qty') }}" />
                </x-table.th>
            @endif

            @if (in_array(request()->query('status'), ['packing', 'shipping']))
                <x-table.th class="hidden {!! 'w-' . $column_widths['pack_units'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="pack_units"
                        title="{{ trans('warehouse::fulfillments.columns.pack_units') }}" />
                </x-table.th>
            @endif

            @if (in_array(request()->query('status'), ['packing', 'shipping', 'picking']))
                <x-table.th class="hidden {!! 'w-' . $column_widths['status'] . '/12' !!} sm:table-cell">
                    <x-sortablelink column="status" title="{{ trans('warehouse::fulfillments.columns.status') }}" />
                </x-table.th>
            @endif
        </x-table.tr>
    </x-table.thead>

    <x-table.tbody>
        @foreach ($fulfillments as $item)
            <x-table.tr data-table-list
                class="relative flex items-center px-1 border-b hover:bg-gray-100 group">
                <x-table.td class="hidden {!! 'w-' . $column_widths['number'] . '/12' !!} sm:table-cell">
                    {{ $item?->document?->document_number }}
                </x-table.td>

                <x-table.td class="hidden {!! 'w-' . $column_widths['name'] . '/12' !!} sm:table-cell">                  
                    <div class="w-20 font-normal group" data-tooltip-target="tooltip-timeline-{{ $item->id }}"
                        data-tooltip-placement="left" override="class">
                        {{ $item?->name }}
                        <div class="w-28 absolute h-10 -ml-12 -mt-6"></div>
                        @include('warehouse::fulfillments.partials.tooltips.timeline')
                    </div>
                </x-table.td>

                <x-table.td class="hidden {!! 'w-' . $column_widths['type'] . '/12' !!} sm:table-cell capitalize">
                    {{ $item?->document?->type }}
                </x-table.td>

                <x-table.td class="hidden {!! 'w-' . $column_widths['warehouse'] . '/12' !!} sm:table-cell">
                    {{ $item?->warehouse?->name }}
                </x-table.td>

                @if (!request()->query('status') || request()->query('status') == 'all')
                    <x-table.td class="hidden {!! 'w-' . $column_widths['status'] . '/12' !!} sm:table-cell">
                        @include('warehouse::fulfillments.partials.table-status-badge')
                    </x-table.td>
                @endif

                <x-table.td class="hidden {!! 'w-' . $column_widths['created_date'] . '/12' !!} sm:table-cell">
                    {{ $item?->created_at }}
                </x-table.td>

                @if (request()->query('status') == 'pending')
                    <x-table.td class="hidden {!! 'w-' . $column_widths['quantity'] . '/12' !!} sm:table-cell">
                        {{ $item?->quantity }}
                    </x-table.td>
                    <x-table.td class="hidden {!! 'w-' . $column_widths['contact_name'] . '/12' !!} sm:table-cell">
                        {{ $item?->document?->contact_name }}
                    </x-table.td>
                    <x-table.td class="hidden {!! 'w-' . $column_widths['fulfill_date'] . '/12' !!} sm:table-cell">
                        {{ $item?->fulfillDate }}
                    </x-table.td>
                @endif

                @if (request()->query('status') == 'picking')
                    <x-table.td class="hidden {!! 'w-' . $column_widths['items'] . '/12' !!} sm:table-cell">
                        <div class="w-20 font-normal group"
                            data-tooltip-target="tooltip-information-{{ $item->id }}" data-tooltip-placement="left"
                            override="class">
                            <span class="material-icons-outlined">
                                visibility
                            </span>
                            <div class="w-28 absolute h-10 -ml-12 -mt-6"></div>
                            @include('warehouse::fulfillments.partials.tooltips.items')
                        </div>
                    </x-table.td>
                    <x-table.td class="hidden {!! 'w-' . $column_widths['picked_quantity'] . '/12' !!} sm:table-cell">
                        {{ $item?->pickedQuantity }}
                    </x-table.td>
                @endif

                @if (in_array(request()->query('status'), ['packing', 'shipping']))
                    <x-table.td class="hidden {!! 'w-' . $column_widths['pack_units'] . '/12' !!} sm:table-cell">
                        <div class="w-20 font-normal group"
                            data-tooltip-target="tooltip-pack-units-{{ $item->id }}" data-tooltip-placement="left"
                            override="class">
                            <span class="material-icons-outlined">
                                visibility
                            </span>
                            <div class="w-28 absolute h-10 -ml-12 -mt-6"></div>
                            @include('warehouse::fulfillments.partials.tooltips.pack-units')
                        </div>
                    </x-table.td>
                @endif

                @if (in_array(request()->query('status'), ['packing', 'shipping', 'picking']))
                    <x-table.td class="hidden {!! 'w-' . $column_widths['status'] . '/12' !!} sm:table-cell">
                        @include('warehouse::fulfillments.partials.table-status-badge')
                    </x-table.td>
                @endif

                <x-table.td class="p-0 " override="class">
                    <x-table.actions :model="$item" />
                </x-table.td>
            </x-table.tr>
        @endforeach
    </x-table.tbody>
</x-table>
